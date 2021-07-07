# PHP Flexible Abstract Syntax Tree for Code Generation 

## Service Providers

The following service providers need to be loaded:
```
\ItiCps\Code\Contracts\CodeInterface::class => \ItiCps\Code\CodeManager::class,
```

Additionally, the providers for the necessary languages need to be loaded, for example:
```
"code.c" => \ItiCps\Code\C\CLangSupport::class,
"code.cpp" => \ItiCps\Code\Cpp\CppLangSupport::class,
```

Some languages depend on others for code generation, so all dependencies need to be loaded (e.g. C++ and PHP depend on C).

## Configuration files

A configuration file is expected registered as `code`. Contents have contain:

```
code.authors = [ <strings> ]
```

