# Contributing to KeiCMS

## Permission

KeiCMS is proprietary and is not open source. Before using, copying or
modifying the project, obtain permission from the copyright holder as
described in [LICENSE](LICENSE). Contact
[contact@keirranblackley.com](mailto:contact@keirranblackley.com) to discuss
proposed contributions and how to submit them.

Contributing does not grant permission to use or redistribute KeiCMS. Any
rights or permissions must be agreed with the copyright holder separately.

## Development setup

With permission and access to the necessary source and dependencies, follow
the requirements and setup instructions in the official `README.md`. Database
schemas are maintained separately and are not included in a standard
checkout. Use a disposable database for integration testing, never production
data.

Keep credentials, keys, configuration containing secrets, logs and database
exports out of version control. Auth0 is experimental and must remain disabled
in production until independently reviewed and validated.

## Making and submitting changes

- Discuss the proposed change with the maintainer before starting substantial
  work.
- Keep changes focused, follow existing project conventions and update relevant
  documentation.
- Add or update tests for changed behavior where appropriate. Run the
  applicable checks described in the README and note any that could not be
  run.
- When submitting a change, describe its purpose, behavior, tests performed and
  any configuration or migration implications. Coordinate the submission
  method with the maintainer.
- Do not include secrets, personal data or production data in submissions.

## Security issues

Report suspected vulnerabilities privately using the instructions in
[SECURITY.md](SECURITY.md), rather than including sensitive details in a
public issue or contribution.
