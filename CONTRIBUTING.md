# Contributing

Bug reports and pull requests are welcome.

## Reporting a bug

Open an [issue](https://github.com/brixion/kolibri-sdk-php/issues) with:

- the SDK, PHP and Guzzle versions you use;
- the API call or model involved;
- what you expected and what happened instead.

Remove access tokens, client secrets and personal data from any request or response you share.

## Making a change

1. Fork the repository and create a branch from `main`.
2. Install the dependencies with `composer install`.
3. Make your change and add a test for it in `tests/`.
4. Run the same checks as CI:

   ```bash
   composer test
   composer analyse
   composer cs:check
   ```

   `composer cs:fix` fixes most code style findings.
5. Open a pull request that explains what changes and why.

## Generated code

The classes in `src/Api` and `src/Model` are based on the Kolibri OpenAPI document and
contain changes made for this SDK. When you update them to a newer API version, keep those
changes. The tests cover the behaviour that must stay the same.
