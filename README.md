# PHP Flexible Abstract Syntax Tree for Code Generation 

## Service Providers

The following service providers need to be loaded:
```
\Ssaezba\PhpFastCode\Contracts\CodeInterface::class => \Ssaezba\PhpFastCode\CodeManager::class,
```

Additionally, the providers for the necessary languages need to be loaded, for example:
```
"code.c" => \Ssaezba\PhpFastCode\C\CLangSupport::class,
"code.cpp" => \Ssaezba\PhpFastCode\Cpp\CppLangSupport::class,
```

Some languages depend on others for code generation, so all dependencies need to be loaded (e.g. C++ and PHP depend on C).

## Documentation

[doc/USAGE.md](doc/USAGE.md): setup, building and writing a tree of nodes, places, the PHP and C nodes, the header
comment of the generated files (`CodeHeader`), the CDML 2 nodes (language `cdml`, to write models for datamodel-tool)
and the usual pitfalls.

## License

MIT. See [LICENSE](LICENSE).
