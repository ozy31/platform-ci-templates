# Changelog

Callers pin a tag or a commit SHA. Breaking changes to inputs, outputs or required
permissions bump the major version.

## v1.1.0 (2026-12-24)

Added, no changes to existing workflows:

- `php-service-ci.yml`: composer validate (lock in sync) and audit, install with plugins
  and scripts disabled, syntax check, then PHP-CS-Fixer, PHPStan and PHPUnit when the
  project has them, optional line-coverage gate. `demo-php/` exercises every step in
  self-test.
- `datadog-deployment.yml`: records a deployment as a Datadog DORA deployment and a
  dashboard event, tagged service/env/version.
- `examples/argocd/`: ApplicationSet that deploys what `gitops-promote` writes, one
  Application per app per cluster, rolled out non-prod first and then prod region by region.
- `examples/github-actions/php-service.yml`: PHP caller from tests to Datadog deployment.

Fixed:

- Examples referenced `@v1.0.0` for workflows that did not exist in that release; they
  now pin `@v1.1.0`.

## v1.0.0 (2026-10-23)

First release: `docker-build-push`, `security-scan`, `terraform-plan-apply`,
`helm-release`, `gitops-promote`, `go-service-ci`, `node-service-ci`, with Bitbucket
Pipelines, GitLab CI and Jenkins equivalents.
