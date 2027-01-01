# Using php-fast-code

php-fast-code builds a tree of nodes (directories, files, classes, methods, sentences...) and writes it with `dump()`.
The nodes of each target language are registered by a *language support*; the code that builds the tree is the same for
all languages, only the node names change.

* [Setup](#setup)
* [Building and writing a tree](#building-and-writing-a-tree)
* [Nodes and places](#nodes-and-places)
* [PHP nodes](#php-nodes)
* [Statements (from the C support)](#statements-from-the-c-support)
* [CDML nodes](#cdml-nodes)
* [Header comment of the generated files](#header-comment-of-the-generated-files)
* [Pitfalls](#pitfalls)
* [Other languages](#other-languages)

## Setup

php-fast-code runs inside an `ssaezba/app-support` application: it uses its container, facades and log. Register the
code manager and the language supports you need as providers in `config/app.php`:

```php
'providers' => [
    \Ssaezba\PhpFastCode\Contracts\CodeInterface::class => \Ssaezba\PhpFastCode\CodeManager::class,
    "code.c" => \Ssaezba\PhpFastCode\C\CLangSupport::class,
    "code.php" => \Ssaezba\PhpFastCode\Php\PhpLangSupport::class,
],
```

A language support may extend another one and needs it registered too: PHP extends C (it takes the statements and
comments of C), and so do C++ and Java. Every language includes the `core` nodes (`directory`, `file`, `text-block`, `string`,
`tab`, `untab`, `new-line`, `empty-line`).

## Building and writing a tree

```php
use Ssaezba\PhpFastCode\Facades\Buffer;
use Ssaezba\PhpFastCode\Facades\Code;
use Ssaezba\PhpFastCode\Facades\CodeFactory;

Code::setCurrentLanguage("php");          // selects the node factory of the language
Buffer::setTabSize(4);

$root = CodeFactory::create("directory", realpath($outputDir));   // absolute path, see Pitfalls
$file = $root->addFile("Greeter", 'Acme\Generated');               // Greeter.php, with namespace
$class = $file->addClass("Greeter");
$class->setFinal(true);
$class->at("constants")->addConst("Greeting", "'Hello'");

$method = $class->addMethod("greet");
$method->setVisibility("public");
$method->setReturn("string");
$method->addParameter("name", "string");
$if = $method->addIf('$name === ""');
$if->addSentence('return self::Greeting');
$if->at("else")->addSentence('return self::Greeting . ", " . $name');

$root->dump();                            // creates the directory and writes Greeter.php
```

`Greeter.php`:

```php
<?php
/**
 * ... header comment (see below) ...
 */
namespace Acme\Generated;

final class Greeter
{
    const Greeting = 'Hello';

    public function greet(string $name): string
    {
        if ($name === "") {
            return self::Greeting;
        } else {
            return self::Greeting . ", " . $name;
        }
    }
}
```

`CodeFactory::create(name, ...args)` creates a node of the current language; the arguments are those of the
constructor of its class. On any block, `add<Name>(...args)` (or `append<Name>`) creates a node and appends it,
`prepend<Name>(...args)` puts it first: `addFile(...)` is `append("file", ...)`, `addCommentLine(...)` is
`append("comment-line", ...)` (the node name is the method name in kebab case). Both return the new node, so the
calls can be chained or the node kept to add more content.

`dump()` writes the node and its contents: a `directory` creates the directory and enters it, a `file` writes its
contents into the file. To get the text of a node instead, call `dump()` between `ob_start()` and `ob_get_clean()`,
or `toString()` on a text node.

## Nodes and places

Every node is a `Node`. Containers are `Block`s; the ones that hold text are `TextBlock`s, which can also have a header
and a footer (`getHeader()`, `getFooter()`, `setConditionalHeader(true)` to print them only when the block has content).
A block may restrict the classes of the nodes it accepts (a `directory` only accepts files and directories): adding
another node is a critical error.

A *place* is a named sub-block where content goes. `$node->at("name")` returns it, and a dotted path walks several
levels: `$class->at("methods.public")`. A block names a child with `->as("name")`:

```php
$section = $file->addTextBlock()->as("helpers");   // later: $file->at("helpers")->addFunction(...)
```

Places let a generator add content in any order and still get it printed in the right one: build the skeleton
first, then fill each place. An unknown place name is a critical error.

## PHP nodes

| Node (`add...`) | Constructor | Methods and places |
|-----------------|-------------|--------------------|
| `file` (`PhpFile`) | `(filename, namespace = "", brief = "", allowDate = true, allowNote = true)` | `addUse(class)`, `setNamespace()`. `filename` has no extension. `allowNote` selects the header (see below). |
| `class` (`PhpClass`) | `(name, superclass = "")` | `setSuperclass()`, `addInterface()`, `addUse(trait)`, `setAbstract()`, `setFinal()`. Places `prolog`, `constants`, `members` (`.public`, `.protected`, `.private`), `methods` (same). `addMethod()` on the class appends to its body; use `at("methods.public")->addMethod()` to choose the section. |
| `interface` (`PhpInterface`) | `(name, superInterface = "")` | Place `methods`. Add methods with `addMethod(name, false)` (no body). |
| `trait` (`PhpTrait`) | `(name)` | Place `methods` (`.public`, `.protected`, `.private`). |
| `enum` (`PhpEnum`) | `(name, scalarType = "")` | `addCase(case, value = "")`, `addUse(trait)`. Places `prolog`, `constants`, `methods`. |
| `const` (`PhpConst`) | `(name, value, uppercase = false, isString = false)` | `value` is PHP code (`"'text'"`, `"[1, 2]"`), or plain text quoted with `isString = true`. |
| `member` (`PhpMember`) | `(name, type = "", value = null, isString = false)` | `setVisibility()`, `setType()`, `setValue()`. |
| `method` (`PhpMethod`) | `(name, hasBody = true)` | `setVisibility()`, `setStatic()`, `setFinal()`, `setAbstract()` (no body), `setReturn(type)`, `addParameter(name, type = "", value = null, isString = false)`. The body is the block itself: add statements to it. |
| `function` (`PhpFunction`) | `(name, hasBody = true)` | `setReturn()`, `addParameter()`. |
| `for-each` (`PhpForEach`) | `(array, element)` | Body is the block: `foreach (array as element) { ... }`. |
| `try` (`PhpTry`) | `(catchCondition)` | Body is the block; the catch block is a place. |
| `match` (`PhpMatch`) | `(expression, assignTo = null, returnMatch = false)` | `addMatchArm(pattern, expression)`. |

## Statements (from the C support)

| Node (`add...`) | Constructor | Notes |
|-----------------|-------------|-------|
| `sentence` | `(sentence, comment = "")` | One statement; the `;` is added. |
| `string` / `text` | `(text)` | A line of text, printed as is (no `;`). |
| `if` | `(condition)` | Body is the block; places `else-if` (add `else-if` nodes) and `else`. |
| `while`, `do` | `(condition)` | |
| `for` | `(init, condition, step)` | |
| `switch` / `case` | `(expression)` / `(label, breakRequired = true)` | Add `case` nodes to the `switch`. |
| `code-block` | `(startComment = "", endComment = "")` | A `{ ... }` block. |
| `comment-line` | `(line, blockComments = false, bottomEmptyLine = false)` | `// line`. |
| `comment-block` | `(line = "", docFormat = false)` | `/* ... */`, or `/** ... */` with `docFormat`; add lines with `addCommentLine()` or `addString()`. |
| `empty-line`, `new-line` | `()` | |
| `tab`, `untab` | `()` | Change the indentation of what follows. |

## CDML nodes
Language `cdml` (`\Ssaezba\PhpFastCode\Cdml\CdmlLangSupport`) writes CDML 2 models, the modeling language of
datamodel-tool. It extends only the core nodes. The nodes write what they are given and do not validate the grammar:
run `cdt-datamodel-tool check` on the result.

| Node (`add...`) | Constructor | Methods and places |
|-----------------|-------------|--------------------|
| `file` (`CdmlFile`) | `(name, extension = "cdml", brief = "")` | Places `imports`, `extensions` and `package`. |
| `import` | `(filename, alias)` | `import "f" as A;` |
| `extension` | `(uri, alias)` | `extension "u" as a;` |
| `package` | `(name, transient = false)` | `name` may be dotted (`A.B.C`). `setTransient()`. |
| `enum` | `(name)` | Children `enum-literal`; the enum writes the commas. |
| `enum-literal` | `(name, label = "", index = null)` | `Open as "open" = 1`. The name is quoted when it is not an identifier. |
| `record` | `(name)` | Members `attribute`, `operation`, `attribute-init`. |
| `basic-type` | `(name)` | Written with the keyword `type`. Children `representation`. |
| `representation` | `(language, nativeType, default = null, kind = "", requires = [])` | `in "php" as "float" = 0.0 is aliased requires "a";`. `kind` is `aliased` or `reference`. |
| `class` | `(name, superclass = "")` | `addInterface(type)`, `setAbstract()`, `setFinal()`, `setSingleton()`, `setTransient()`. An empty class is written `class X;`. |
| `interface` | `(name, superInterface = "")` | `setVirtual()`. Only `operation` members, written without flags. |
| `attribute` | `(name, type, cardinality = "", value = null)` | `setVisibility()`, `setTransient()`, `setDerived()`, `setPermission("readonly"\|"writeonly")`, `setAlias(member, field)`. |
| `reference` | `(name, type, cardinality = "", relation = "->")` | `relation` is `->`, `=>` or `->>`. `setTarget()`, `setRefines()`, `setResolution("lazy"\|"volatile")`, `setValue()`, and the flags of `attribute`. |
| `operation` | `(name, returnType = "", returnCardinality = "", returnKind = ":")` | `addParameter(...)`, `setVisibility()`, `setFinal()`, `setAbstract()`, `setStatic()`. |
| `parameter` | `(name, type, cardinality = "", direction = "", kind = ":", value = null)` | `direction` is `in`, `inout` or `out`; `kind` is `:` or `->`. Written inside the operation. |
| `attribute-init` | `(name, value)` | `name = value;` |
| `reference-init` | `(name, value)` | `name <- value;` |
| `comment-line`, `comment-block` | `(line)`, `(line = "", docFormat = false)` | `// line`, `/* */` or `/** */`. |

`newLine` nodes (`addNewLine()`) are allowed in packages, classes, records, types and interfaces: no blank line is
written unless you add one. The layout is 4 spaces and one member per line.

**Values are CDML text.** As in the PHP nodes, `type`, `cardinality`, `value` and `default` are written as given. The
static helpers of `\Ssaezba\PhpFastCode\Cdml\CdmlValue` build them:

| Helper | Result |
|--------|--------|
| `string($s)` | `"text"` (quoted and escaped) |
| `type($t)` | `@T` |
| `record(["a" => "1", "b" => CdmlValue::string("x")])` | `{ a = 1, b = "x" }` |
| `list(["1", "2"])` | `[1, 2]` |
| `object("T", ["a" => "1"], ["r" => "Other"])` | `T { a = 1, r <- Other }` |
| `objects([...])` | `[T {}, T {}]` |
| `optional()` | `?` |
| `array()`, `array(1)`, `array(null, 5)`, `array(1, 5)` | `[]`, `[1..]`, `[..5]`, `[1..5]` |
| `map()`, `map("name")` | `{}`, `{ name }` |

**Annotations.** `annotate(name, details)` is available on every model element (not `addAnnotation`: the `add...`
magic would take it as a node). One detail is written `with Name::key = "v"`, several `with Name details k = "v", j = "w"`.
Each annotation goes on its own line, one level deeper than the element. Values are always quoted.

**Documentation comments.** `setDoc(text)` writes `/** ... */` just before the element (one line, or several lines
with ` * `). A `comment-block` with `docFormat = true` writes the same text anywhere.

```php
Code::setCurrentLanguage("cdml");
$file = CodeFactory::create("file", "tasks");
$package = $file->at("package")->addPackage("MyApp.Model");
$priority = $package->addEnum("Priority");
$priority->addEnumLiteral("Low", "low");
$priority->addEnumLiteral("High", "high");
$task = $package->addClass("Task");
$task->setDoc("A thing to do");
$task->addAttribute("title", "EString");
$task->addAttribute("done", "EBoolean", "", "false")->annotate("eData", ["get" => "is"]);
$task->addAttribute("priority", "Priority", "", "Low");
$task->addReference("subtasks", "Task", CdmlValue::map("title"), "=>");
$task->addOperation("isUrgent", "EBoolean");
```

writes, in `tasks.cdml` when the file is inside a `directory`:

```
package MyApp.Model {
    enum Priority {
        Low as "low",
        High as "high"
    }
    /** A thing to do */
    class Task {
        title : EString;
        done : EBoolean = false
            with eData::get = "is";
        priority : Priority = Low;
        subtasks => Task { title };
        isUrgent () : EBoolean;
    }
}
```

(The example is `tests/Cdml/UsageExampleTest.php`.)

**Round trip test.** `tests/RoundTrip/RoundTripTest.php` builds four models with the nodes (the two `tasks.cdml` of the
app templates, `models/all-constructs.cdml` with every construct of the grammar, and a part of datamodel-tool's
`datamodel.cdml`), runs `cdt-datamodel-tool check --json --normalize-ids` on the original text and on the generated
file, and requires the same JSON once `tokenFilename`, `tokenLine` and `tokenColumn` are removed:

```
vendor/bin/phpunit --filter RoundTrip
CDT_DATAMODEL_TOOL=/path/to/datamodel-tool/bin/cdt-datamodel-tool vendor/bin/phpunit --filter RoundTrip
```

`CDT_DATAMODEL_TOOL` defaults to `/home/ssaez/GIT/GitHub/datamodel-tool/bin/cdt-datamodel-tool`; the test is skipped
when the tool is missing. The tool is not a Composer dependency.

## Header comment of the generated files

Files are written with a header comment taken from `CodeHeader` (namespace `Ssaezba\PhpFastCode\Core`). A generator sets
it once, before building the tree, from the `composer.json` of the project it generates for:

```php
use Ssaezba\PhpFastCode\Core\CodeHeader;

$warning = CodeHeader::configure("my-generator", $composerFile);   // null: composer.json of the current directory
if ($warning) {
    Log::warning($warning);   // e.g. no composer.json: the header only has the signature
}
```

A file created with `allowNote = true` (the default) gets the header of generated code, ending with the signature
`Code generated by my-generator. Do not edit.`. A file created with `allowNote = false` gets the header of the project
without the signature: use it for files generated once as a template of hand-written code. `vendor/bin/php-file-header`
(app-support) keeps the headers of the project files up to date and skips the files with the signature.

## Pitfalls

* **Working directory.** A `directory` node `chdir()`s into itself while it is dumped, and its files are written with
  relative names. Give the root directory an absolute path (`realpath()` after creating it), and do not rely on the
  working directory inside the generator while `dump()` runs.
* **Registering a language twice** is an error (`Support for language 'php' already registered!`). Language supports
  register themselves when the `Code` facade is first resolved. Tests that create several application instances in
  the same process must clear the resolved facades between them (see `app/Console.php` of the app templates).
* **Unknown node or place names** are critical errors that end the program: check the tables above, or the
  `$constructs` array of the language support (`src/Code/<Lang>/<Lang>LangSupport.php`).
* **`value` arguments are code.** Values of constants, members and parameters are written as they are given; pass
  `isString = true` to quote a plain string.

## Other languages

The name in the first column is the one of `Code::setCurrentLanguage()`.

| Language | Provider | Notes |
|----------|----------|-------|
| `c` | `\Ssaezba\PhpFastCode\C\CLangSupport` | `cfile`, `hfile`, functions, statements, `typedef`, `struct-decl`. |
| `c++` | `\Ssaezba\PhpFastCode\Cpp\CppLangSupport` | Extends C: classes, methods, namespaces. |
| `ada` | `\Ssaezba\PhpFastCode\Ada\AdaLangSupport` | Packages, specs and bodies, separate units. |
| `java`, `python`, `ts`, `plantuml` | `JavaLangSupport`, `PyLangSupport`, `TSLangSupport`, `PlantUmlLangSupport` in `src/Code/<Lang>/` | Less used. |
| `cdml` | `\Ssaezba\PhpFastCode\Cdml\CdmlLangSupport` | CDML 2, the current modeling language of datamodel-tool (see [CDML nodes](#cdml-nodes)). |
| `idml` | `\Ssaezba\PhpFastCode\Idml\IdmlLangSupport` | The previous modeling language of datamodel-tool. CDML 2 is the separate language `cdml` (see above). |

The language supports used in production are PHP (by `ssaezba/datamodel-tool` and `ssaezba/grammar-gen`), C++ and Ada
(by `ssaezba/datamodel-tool`). Their generators are the best examples of advanced use: `src/Code/Php/` of datamodel-tool
and `src/Output/Php/` of grammar-gen.
