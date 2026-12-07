# Migrate Red Hat Enterprise Linux to Oracle Linux

## Introduction

### About this Workshop

Oracle Linux is an enterprise operating system designed to run demanding applications reliably and securely, on premises and in the cloud.

Migrating from Red Hat Enterprise Linux (RHEL) to Oracle Linux gives organizations greater control over operating costs while preserving a familiar Linux environment. Key reasons to consider Oracle Linux include:

- **Control software and support costs.** Oracle Linux is free to download, use, and update. Choose commercial support where needed, with coverage beyond the operating system depending on the support level.
- **Preserve application compatibility.** Oracle Linux provides application binary compatibility with RHEL, allowing organizations to retain existing applications while building on familiar administration skills.
- **Simplify patching and management.** Ksplice applies eligible security fixes without rebooting, while OS Management Hub centralizes package updates and monitoring. Access depends on the deployment environment and support entitlement.
- **Choose the kernel that fits your workload.** Oracle Linux offers the Red Hat Compatible Kernel (RHCK) and Unbreakable Enterprise Kernel (UEK). Choose based on workload requirements and software certification.

In this hands-on workshop for Oracle partners, you will migrate one VM in place from RHEL 9.8 to Oracle Linux 9.8 in your own Oracle Cloud Infrastructure (OCI) tenancy. Familiar Linux commands and services remain in use while the operating-system identity, repositories, packages, and kernel change. You will inspect these changes and verify that the existing Apache application continues to work.

The workshop covers environment setup, application deployment on RHEL, optional Linux command practice, migration readiness, conversion, kernel patching and selection, and package management.

You will create the network and VM in Lab 1 and deploy Shipment Tracker on RHEL in Lab 2. You can pause after Lab 2 with the app working on RHEL. When you are ready to explore migration, take optional Lab 3 for Linux practice or go straight to the migration assessment in Lab 4.

Customers with eligible RHEL installations in private data centers can use Oracle Linux Support and keep their applications on RHEL. They can decide whether and when to migrate. Coverage depends on the packages, versions, and support topics in scope. [Oracle Open Source Support Policies](https://www.oracle.com/contracts/docs/enterprise_linux_support_policies_069172.pdf#page=6)

Estimated Workshop Time: about 6 hours 30 minutes, including optional Lab 3, orientation, downloads, provisioning, reboots, agent registration, and job execution. Allow another 30-60 minutes for tenancy setup and 15-30 minutes for cleanup.

### About Product/Technology

**Oracle Linux** is an enterprise operating system for running applications on premises and in the cloud. It is the migration target for the RHEL VM used in this workshop.

**The migrate-to-oracle-linux utility** checks migration readiness, converts distribution packages and repositories, installs the selected kernel, and produces reports. This workshop uses a pinned script version from Oracle's `migrate-to-ol` repository. The repository describes the scripts as community-based and not officially supported by Oracle.

**Red Hat Compatible Kernel (RHCK)** and **Unbreakable Enterprise Kernel (UEK)** are the two kernel choices used here. RHCK provides compatibility with the corresponding RHEL kernel; UEK is Oracle's kernel for performance and scalability.

**Oracle Ksplice** applies supported fixes to running Linux components without requiring a reboot. This workshop uses the Uptrack client for live kernel patching; access and patch availability depend on the kernel and service requirements.

**OS Management Hub (OSMH)** is an OCI service for centrally viewing software inventory and managing operating-system updates.

**Oracle Cloud Infrastructure (OCI)** supplies the workshop's compute, networking, and storage. Your computer provides the browser and terminal used to access your tenancy and workshop VM.

**Apache HTTP Server** hosts the workshop's HTML application. Its `MIGRATION_WORKLOAD_OK` marker provides a simple application check at the lab checkpoints.

### Objectives

- Create the destination network and import a RHEL application image.
- Launch and verify a RHEL VM built from the imported image.
- Deploy Shipment Tracker on RHEL and record order 1042's Packed timestamp.
- Practice Linux commands and assess migration readiness.
- Convert the VM to Oracle Linux 9.8 with RHCK and verify application continuity.
- After reboot, confirm that order 1042 retains its original Packed timestamp and can save a new Dispatched event.
- Review the migration reports and package exceptions.
- Apply available Ksplice patches on RHCK and verify that the VM has not rebooted.
- Install UEK, select it as the default kernel, and verify it after reboot.
- Register the VM with OSMH, inspect its inventory, and verify an available package update.

### Prerequisites

- Your own OCI tenancy, a dedicated workshop compartment, a selected commercial OCI region, and administrator-approved permissions.
- Capacity for one x86\_64 `VM.Standard.E5.Flex` VM with 1 OCPU, 12 GB RAM, and at least 50 GB boot storage or the image minimum.
- A local browser, OpenSSH tools, and a private SSH key that you control.
- The prepared RHEL 9.8 image URL supplied privately by the workshop owner.
- Eligible Ksplice access and OSMH setup completed by your administrator.

Complete the shared Get Started page, then review the prerequisites in [Lab 1](../environment/environment.md). This workshop uses billable resources. OSMH is not available on Free Tier instances; see [Oracle's service prerequisites](https://docs.oracle.com/en-us/iaas/osmh/doc/getstarted.htm).

Allow extra time for tenancy preparation and cleanup beyond the source agenda. To complete the full migration workshop, follow Labs 1, 2, and 4 through 8 in order. Lab 3 is optional.

### Workshop Architecture

Use the OCI Console and SSH from your computer to work with one VM in a public subnet in your workshop compartment. The VM starts from the prepared RHEL image with a baseline Apache workload. Add Shipment Tracker on RHEL before migration. In Lab 5, return to the same app URL on Oracle Linux and verify that it can read the original shipment history and save a new update. Check the baseline Apache workload through Ksplice patching, the switch to UEK, and OSMH package management. In Lab 8, save your results locally before cleaning up the OCI resources.

### Workshop Schedule

The agenda totals 320 minutes of planned student activity, including optional Lab 3. Allow about six hours and 30 minutes including downloads, provisioning, reboots, agent registration, and job execution. Use the same workshop VM for every lab you complete.

| Session | Minutes |
| --- | ---: |
| Orientation | 15 |
| Lab 1: Build and Verify the Migration Environment | 45 |
| Lab 2: Deploy Shipment Tracker on RHEL | 30 |
| Lab 3: Linux Command-Line Quickstart (Optional) | 60 |
| Lab 4: Assess Readiness and Protect the Source | 30 |
| Lab 5: Migrate to Oracle Linux | 40 |
| Lab 6: Explore Rebootless Patching with Ksplice | 30 |
| Lab 7: Explore Oracle Linux Kernel Choices | 30 |
| Lab 8: OS Management Hub Quickstart on OCI | 40 |
| Resource cleanup at the end of Lab 8 | 15-30 extra |
| **Workshop activity total** | **320** |

The table allows 40 minutes for Lab 8 tasks; agent registration and job execution require additional time.

### Learn More

- [Creating a VCN with internet connectivity](https://docs.oracle.com/en-us/iaas/Content/Network/Tasks/quickstartnetworking.htm)
- [Importing a custom image](https://docs.oracle.com/en-us/iaas/Content/Compute/Tasks/custom-images-import.htm)
- [Oracle Linux](https://www.oracle.com/linux/)
- [Migration utility documentation](https://github.com/oracle/migrate-to-ol/blob/main/README-migrate-to-oracle-linux.md)
- [Oracle Linux kernel choices](https://docs.oracle.com/en/operating-systems/oracle-linux/9/boot/oracle_linux9_kernel_version_matrix.html)
- [Ksplice availability](https://docs.oracle.com/en/operating-systems/oracle-linux/ksplice-user/ksplice-AboutOracleKsplice.html)
- [Getting started with OSMH](https://docs.oracle.com/en-us/iaas/osmh/doc/getstarted.htm)



## Acknowledgements

- Perside Foster, Principal Solution Engineer, Oracle
- Rosario Spiezia, Principal Sales Consultant, Oracle
- Mitch Dsouza, Principal Presales Consultant, Oracle Cloud Infrastructure Software
- Nick Mader, Global Channel Enablement & Strategy Director, Open Source Solutions, Oracle
- Last Updated By/Date - Perside Foster, Nov 2026
