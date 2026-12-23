# Argo CD: the receiving end of gitops-promote

`gitops-promote.yml` writes the new image tag to
`apps/<app>/<env>/values.yaml` in the GitOps repository and opens a PR.
`applicationset.yaml` is what turns those files into running workloads:

| Change | What happens |
| --- | --- |
| Promotion PR merged for `apps/payments-api/prod/values.yaml` | The `payments-api` Application of every `env=prod` cluster syncs |
| New cluster registered with `env=prod, region=sa-east-1` | Every app with a `prod/values.yaml` appears there, no new manifest |
| New `apps/<app>/test/values.yaml` | The app is deployed to every `env=test` cluster |
| `apps/<app>/prod/eu-west-1.yaml` added | Region override layered on top, only for that region |

Rollout order uses ApplicationSet progressive sync (`RollingSync`):
non-prod first, then prod in `eu-west-1`, then the remaining prod regions,
each step waiting for the previous one to be healthy. Progressive sync must
be enabled on the ApplicationSet controller
(`applicationsetcontroller.enable.progressive.syncs: "true"`), and it turns
off automated sync per Application while a step is pending.

Self-test validates the manifest against the Argo CD CRD schema.
