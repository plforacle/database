# OLVM PoC Assistant

## Introduction

### About this Workshop

Before deploying Oracle Linux Virtualization Manager (OLVM), an administrator needs to check the planned hosts, network, and storage. The OLVM PoC Assistant guides that review, explains what evidence to collect, and records gaps and decisions.

You will build a workspace in your Oracle Cloud Infrastructure (OCI) tenancy and use the assistant in your browser. You will compare two OLVM deployment plans, investigate a failed readiness check, and export a practice report.

Estimated Workshop Time: 2 hours 25 minutes. Allow extra time for account setup, instance provisioning, and package downloads. Confirm the schedule in a pilot run.

### About the Technology

- **OCI and Oracle Linux** provide one VM per learner to run JupyterLab.
- **JupyterLab** displays the interactive Python notebook. Your browser reaches it through an SSH tunnel.
- **OLVM** manages KVM hosts and their virtual machines. In the standalone topology, the Manager runs on a dedicated node. In the self-hosted engine topology, it runs as a VM on the managed hosts.
- **The OLVM PoC Assistant** guides readiness, preparation, deployment verification, storage and networking, test VM creation, live migration, and planned host maintenance. This workshop uses sample evidence in Checkpoint A. Actual OLVM deployment requires separate infrastructure and administrator actions.

### Objectives

- Create the network and launch an Oracle Linux VM.
- Install JupyterLab and start the notebook from your browser.
- Compare the two deployment options and investigate a sample blocker.
- Save, export, and reopen a practice readiness record.

### Prerequisites

- An OCI tenancy, an approved region and compartment, and permission to create and remove network and compute resources. To create a compartment, you need the appropriate IAM permission. You can also use a compartment your administrator assigns to you.
- Capacity for one Oracle Linux 9 VM per learner. Check your tenancy's limits and charges before provisioning.
- A local browser and OpenSSH client with `ssh`, `ssh-keygen`, and `scp`.
- The full `OLVM_PoC_Assistant-main.zip` workshop package from your workshop owner. It contains the notebook, Python helper files, and requirements.

### Workshop Architecture

```text
Your computer                                OCI workshop compartment
Browser at localhost:8888                    VCN and public subnet
        |                                             |
Local SSH client ===== SSH on TCP 22 ===== Oracle Linux VM
                                            JupyterLab at 127.0.0.1:8888
                                            OLVM PoC Assistant notebook
```

The VM stores the notebook and practice files. The two OLVM architecture diagrams in the notebook describe the environments learners assess using sample records.

### Workshop Schedule

| Session | Estimated minutes |
| --- | ---: |
| Introduction and Get Started | 10 |
| Lab 1. Build and Verify the OCI Environment | 40 |
| Lab 2. Install and Access JupyterLab | 25 |
| Lab 3. Set Up the OLVM PoC Assistant | 20 |
| Lab 4. Walk Through a Practice OLVM PoC | 30 |
| Lab 5. Save Your Results and Clean Up | 20 |
| Total | 145 |

Open **Get Started**, then proceed to **Lab 1**.

## Learn More

- [Launching your first Linux instance](https://docs.oracle.com/en-us/iaas/Content/Compute/tutorials/first-linux-instance/overview.htm)
- [JupyterLab documentation](https://jupyterlab.readthedocs.io/en/stable/)

## Acknowledgements

- This workshop uses the OLVM PoC Assistant project and follows the structure of the *Migrate Red Hat Enterprise Linux to Oracle Linux* LiveLabs workshop.
