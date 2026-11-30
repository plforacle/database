# Walk Through a Practice OLVM PoC

## Introduction

Use Checkpoint A to see how a deployment choice changes the plan and how the assistant flags a readiness problem. All observations in this exercise come from the notebook's synthetic examples.

### Objectives

- Compare the standalone Manager and self-hosted engine plans.
- Review a complete synthetic readiness example.
- Find the host and check that block a second scenario.

Estimated Time: 30 minutes

## Task 1: Compare the deployment plans

1. Open **Checkpoint A > 1 · Plan**. In **Deployment**, select the three-node standalone Manager option. Identify the dedicated Manager and both KVM hosts in the diagram.
1. Select the two-node self-hosted engine (SHE) option. Find the Engine VM on the managed hosts. Note how Engine placement changes between the diagrams.
1. Return to standalone Manager for the rest of this exercise. The topology change notice means that any earlier observations remain available as history and do not count toward readiness under the new plan.

## Task 2: Review a complete practice record

1. In **1 · Plan**, scroll to **Try the workflow with synthetic data**. Set **Synthetic practice** to **Complete example**, then click **Load synthetic walkthrough**.
1. Open **3 · Review and files**. Confirm that the result contains **Practice only** and says the sample would be ready for native preparation. Checkpoint A assesses readiness for preparation. Later tabs cover preparation and deployment outcomes.
1. Open **2 · Checks**. Choose a check group and a check with a target. Identify the expected observation, the sample value, and the reason the check passes.

## Task 3: Investigate a failed OS check

1. Back in **1 · Plan**, choose **Wrong host OS** and click **Load synthetic walkthrough**.
1. In **3 · Review and files**, find the entry for `R05` on `host01`. Note the status and reason. Other entries can reflect dependencies on the failed check.
1. In **2 · Checks**, choose **Operating system and capacity**, then select `R05` for `host01`. Compare the reported OS version with the selected software profile. Write down which host you would check, what evidence you would collect again, and why it needs to match the profile.
1. Keep the failed scenario open for Lab 5 so the exported report shows the blocker you investigated.

## Acknowledgements

- The practice controls and evaluation behavior come from the OLVM PoC Assistant's Checkpoint A workflow.
