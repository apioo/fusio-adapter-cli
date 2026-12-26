Fusio-Adapter-Cli
=====

[Fusio] adapter which provides a way to execute a CLI command and returns the response

    composer require fusio/adapter-cli
    php bin/fusio system:register "Fusio\Adapter\Cli\Adapter"

## Environment variables

All uri fragments and query parameters are passed as environment variables to the command. The names are upper-cased,
every character outside `A-Z`, `0-9` and `_` is replaced by `_` and they are prefixed with `PARAM_`, i.e. the query
parameter `foo` is available as `$PARAM_FOO`. Those values contain untrusted user input.

Variables configured at the `env` option of the action are passed without prefix.

[Fusio]: https://www.fusio-project.org/
