# OS Management Hub Quickstart on OCI

## Introduction

Complete this lab after Lab 7 to learn how OS Management Hub (OSMH) manages software inventory and package updates from the OCI Console. Lab 8 is required to complete the workshop.

Follow Tasks 1 through 5 below using the same `ol-migrate-rhel-source` VM and its Apache application. Confirm the permissions and connectivity listed below before starting.

You will set up OSMH for your compartment, register this VM, and run an update job. Oracle Cloud Agent runs on the VM and provides the OS Management Hub Agent plugin used for registration.

### Objectives

- Set up software sources and a registration profile.
- Register the migrated OCI VM and view its inventory.
- Apply an available package update and verify the job and application.

Estimated Time: 40 minutes, plus agent registration and job execution time. Allow another 15-30 minutes to save results and clean up.

### Prerequisites

These prerequisites apply to Tasks 1 through 5 on the migrated VM.

- Complete the migration, Ksplice, and kernel-choice exercises. Keep their results.
- Use the same OCI region, compartment, VM, SSH account, and key as the earlier labs.
- Have Console permissions to manage OSMH resources, software sources, and the VM's agent plugins. Complete [Administrator setup](../administrator-setup/administrator-setup.md) before continuing.
- The VM must reach the OSMH service and software sources. Use the network from Lab 1; resolve any connectivity failure before registering.

## Task 1: Check the migrated VM and Oracle Cloud Agent

1. Connect to `ol-migrate-rhel-source` using your existing SSH connection. Confirm its identity and check for Oracle Cloud Agent:

    ```bash
    <copy>
    hostname
    grep -E '^(ID|VERSION_ID)=' /etc/os-release
    uname -m
    rpm -q oracle-cloud-agent
    </copy>
    ```

    Expect the workshop hostname, `ID="ol"`, version 9.8, and `x86_64`. OSMH requires Oracle Cloud Agent 1.40 or later. A missing agent is possible on this imported image.

2. If the agent is missing or older than 1.40, check for the OCI software repository:

    ```bash
    <copy>
    sudo dnf repolist --all | grep -i oci
    </copy>
    ```

    Oracle Cloud Agent is supplied through the OCI software source. If `ol9_oci_included` is already defined but disabled, enable it with `sudo dnf config-manager --enable ol9_oci_included`.

    If the command prints nothing, add the repository using the block below. In the OCI Console, look at the region name in the top-right corner, such as **US East (Ashburn)**. The Console shows a display name here. Match that name to the table below and replace `YOUR_OCI_REGION` with the value in the second column:

    | OCI Console region | Value for `OCI_REGION` |
    | --- | --- |
    | US East (Ashburn) | `us-ashburn-1` |
    | Germany Central (Frankfurt) | `eu-frankfurt-1` |

    For Ashburn, enter `OCI_REGION='us-ashburn-1'`, including the `us-` prefix. For another region, find its **Region Identifier** in [Oracle's region table](https://docs.oracle.com/en-us/iaas/Content/General/Concepts/regions.htm). This block uses the commercial OCI domain `oraclecloud.com`:

    ```bash
    <copy>
    OCI_REGION='YOUR_OCI_REGION'
    sudo tee /etc/yum.repos.d/oci-included-ol9.repo >/dev/null <<EOF
    [ol9_oci_included]
    name=Oracle Software for OCI users on Oracle Linux 9 (\$basearch)
    baseurl=https://yum.${OCI_REGION}.oci.oraclecloud.com/repo/OracleLinux/OL9/oci/included/\$basearch/
    gpgkey=file:///etc/pki/rpm-gpg/RPM-GPG-KEY-oracle
    gpgcheck=1
    enabled=1
    EOF
    </copy>
    ```

    Refresh the source and check package availability:

    ```bash
    <copy>
    sudo dnf --refresh --disablerepo='*' --enablerepo=ol9_oci_included list --available oracle-cloud-agent
    </copy>
    ```

    When the package is listed, install it:

    ```bash
    <copy>
    sudo dnf install oracle-cloud-agent
    </copy>
    ```

    If repository access or package lookup fails, save the error and review the [Oracle repository example](https://blogs.oracle.com/linux/ocifs-oke-and-object-storage) and [agent installation guidance](https://docs.oracle.com/en-us/iaas/Content/Compute/Tasks/manage-plugins.htm) with your workshop owner or tenancy administrator. Resolve this before continuing.

3. Start the agent and check the application:

    ```bash
    <copy>
    sudo systemctl enable --now oracle-cloud-agent
    rpm -q oracle-cloud-agent
    systemctl is-active oracle-cloud-agent
    systemctl is-active httpd
    curl --fail --silent http://127.0.0.1/ | grep MIGRATION_WORKLOAD_OK
    </copy>
    ```

    Expect a current agent, both services `active`, and the workload marker.

## Task 2: Set up OSMH in the Console

1. Sign in to the OCI Console. Select the VM's region and compartment, then open **Observability & Management > OS Management Hub > Overview**.

    ![The OS Management Hub Overview page with the VM region selected in the OCI Console.](images/osmh-overview-console.png "The OS Management Hub Overview page with the VM region selected in the OCI Console.")

1. Confirm with your tenancy administrator that the workshop compartment is ready for OSMH. If **Policy Advisor** shows **Configure** for `osmh-instances` or you cannot access IAM, send the administrator your region, compartment name or OCID, and the exact finding or access error. Ask them to verify that the instance dynamic group's matching rule covers the VM's compartment and its policies grant managed-instance access. The advisor checks Oracle's standard group names, so a custom group can produce a warning. Use the administrator's confirmation before registering the VM. [Administrator setup](../administrator-setup/administrator-setup.md) and [Oracle Policy Advisor guidance](https://docs.oracle.com/en-us/iaas/osmh/doc/policy-advisor.htm)

1. Open **OS Management Hub > Software sources** in the VM's region. Set **Compartment** to your workshop compartment and clear any **Name** filter. Check the following four Oracle Linux 9 sources. If all four show **Active**, continue directly to **Profiles > Create profile**.

    | Search text | Source name to select |
    | --- | --- |
    | `baseos` | `ol9_baseos_latest-x86_64` |
    | `appstream` | `ol9_appstream-x86_64` |
    | `uekr8` | `ol9_uekr8-x86_64` |
    | `oci_included` | `ol9_oci_included-x86_64` |

    ![The OSMH Software sources page showing the compartment filter, Active sources, and Add vendor software source button.](images/osmh-software-sources-list.png "The OSMH Software sources page showing the compartment filter, Active sources, and Add vendor software source button.")

    If a source is missing, use the following steps for that source:

    1. Check the main **Software sources** list in the **root compartment**. If the source is **Active** there, go directly to **Replicate software source** below. If your permissions prevent viewing root sources or performing an action, give your OSMH administrator the exact missing source names, region, and destination compartment so they can complete the remaining actions.

    1. If the source is absent from root, an authorized administrator selects **Add vendor software source** in root. Choose **Oracle**, **Oracle Linux 9**, and **x86\_64**. In **Search and Filter**, search by **Name** using the table above. Select the exact source, then select **Add vendor software source** at the bottom of the form. Clear the previous **Name** filter before searching for another source. Return to the root list and confirm each source is **Active**. [Adding vendor software sources](https://docs.oracle.com/en-us/iaas/osmh/doc/add-vendor-software-sources.htm)

        ![Oracle, Oracle Linux 9, and x86\_64 selected when adding a vendor software source.](images/osmh-software-source-os-selection.png "Oracle, Oracle Linux 9, and x86\_64 selected when adding a vendor software source.")

        ![The Search and Filter menu with Name available for filtering software sources.](images/osmh-software-source-name-filter.png "The Search and Filter menu with Name available for filtering software sources.")

        ![UEK Release 8 selected, with arrows identifying the Name filter clear control and Add vendor software source button.](images/osmh-software-source-add-uek8.png "UEK Release 8 selected, with arrows identifying the Name filter clear control and Add vendor software source button.")

    1. **Replicate software source.** From the root list, select the Active sources missing from your workshop compartment. Choose **Actions > Replicate software source**, select your workshop compartment as the destination, then select **Replicate**. [Replicating vendor software sources](https://docs.oracle.com/en-us/iaas/osmh/doc/replicate-vendor-software-sources.htm)

    1. Switch the **Compartment** filter back to your workshop compartment. Clear the **Name** filter and confirm all four sources show **Active** before creating the profile.

1. Open **Profiles > Create profile**. Enter a unique name such as `ol-migrate-osmh-oci-STUDENT_ID`, replacing `STUDENT_ID` with your suffix. Select your lab compartment and the following settings:

    | Setting | Value |
    | --- | --- |
    | Instance location | Oracle Cloud Infrastructure |
    | OS vendor | Oracle |
    | OS version | Oracle Linux 9 |
    | Architecture | x86\_64 |
    | Profile type | Software source |
    | Software sources | The four Active sources you verified on the Software sources page |

    ![The four Oracle Linux 9 software sources selected for the OSMH registration profile.](images/osmh-profile-software-sources.png "The four Oracle Linux 9 software sources selected for the OSMH registration profile.")

1. Review the profile and select **Create**. Keep its name for the next task.

## Task 3: Register this VM with OSMH

1. Open **Compute > Instances** and select `ol-migrate-rhel-source`. Open **Management**, then locate **Oracle Cloud Agent**.

1. Find **OS Management Hub Agent** and select **Enable** from its actions menu. Choose the profile you created in Task 2, then select **Set profile**.

    ![The Set profile dialog with Oracle Linux 9, x86\_64, and the workshop registration profile selected.](images/osmh-registration-set-profile.png "The Set profile dialog with Oracle Linux 9, x86\_64, and the workshop registration profile selected.")

    Because the VM came from a custom image, you might need to select **Oracle Linux 9** and **x86\_64** manually to display matching profiles. If the plugin is missing or reports `NOT_SUPPORTED`, stop and review the image and agent with your workshop owner or tenancy administrator.

1. Allow up to 10 minutes for the plugin to start. Open **OS Management Hub > Instances** in the same compartment and find your VM. Confirm its status is **Active**.

1. Open its details. Confirm the hostname, Oracle Linux 9 identity, software sources, and installed-package inventory. Inventory can take a few additional minutes to appear.

## Task 4: Apply one available package update

1. On the VM's OSMH details page, open **Updates**. Choose one available update for a small, installed non-kernel package. Review its dependencies and target version.

    If no suitable update is available, record **No package update available** and continue to Task 5. Registration and inventory can still be verified, but do not claim an update was applied.

1. In the same SSH session, set the selected package name and display its current version:

    ```bash
    <copy>
    PACKAGE='YOUR_PACKAGE'
    rpm -q "$PACKAGE"
    </copy>
    ```

    Replace `YOUR_PACKAGE` before running. Note this version so you can compare it after the job.

1. In the Console, select the package update and select **Update**. On the **Update packages** page, select **Immediately**. Enter a name such as `ol-migrate-update-STUDENT_ID` in **Work request name**. Review the target VM and selected package, then select **Update** to submit the request.

1. Open the instance's **Work requests** tab and select the resulting request. Wait for successful completion and review its messages. If it fails, inspect the error messages before retrying.

    ![The package-update work request shows Succeeded and 100 percent complete in OSMH.](images/osmh-package-update-succeeded.png "The package-update work request shows Succeeded and 100 percent complete in OSMH.")

## Task 5: Verify the result and application

1. If you ran an update, query the package again in the same SSH session:

    ```bash
    <copy>
    rpm -q "$PACKAGE"
    </copy>
    ```

    Compare the installed version with the earlier value and the job's target version. A submitted job alone does not confirm that the package changed.

1. Check the application:

    ```bash
    <copy>
    systemctl is-active httpd
    curl --fail --silent http://127.0.0.1/ | grep MIGRATION_WORKLOAD_OK
    </copy>
    ```

    Expect `active` and the workload marker. Open `http://<public-ip>/` in your browser and confirm the workshop page still appears. Review any reboot requirement reported by the update job before planning further maintenance.

    ![NetworkManager has a newer installed version after the update, Apache is active, and the application returns MIGRATION_WORKLOAD_OK.](images/osmh-package-application-verification.png "NetworkManager has a newer installed version after the update, Apache is active, and the application returns MIGRATION_WORKLOAD_OK.")

1. Confirm the instance remains Active in OSMH.

## Task 6: Save your results and clean up OCI resources

1. Save your package update result and any OSMH job history you need. Confirm the migration reports you downloaded in Lab 5 open on your computer. Copy any other files you want to keep from the VM before terminating it.

1. Open your workshop resource inventory. Confirm each resource belongs to this workshop and record anything you intentionally retain. Retained resources can incur charges.

1. In OSMH, save any needed job history and wait for running work requests to finish. Open **Instances**, select the workshop VM, and select **Unregister**. Keep the VM and agent running until unregistering completes. Confirm that the instance disappears from OSMH. Unregistering removes its job history; disabling the plugin alone does not remove its registration. See [the OSMH unregister procedure](https://docs.oracle.com/en-us/iaas/osmh/doc/unregister-instance.htm).

1. Delete the registration profile created for this workshop after no instances use it. Remove only software sources added exclusively for this workshop and no longer referenced. Keep shared vendor sources and profiles.

1. In **Compute > Instances**, open `ol-migrate-rhel-source` and select **Terminate**. Select the option to permanently delete its attached boot volume. Confirm the instance and compartment before submitting. This deletes the workshop VM and its on-VM files.

1. Open **Block Storage > Boot volumes** and **Boot volume backups**. Delete any workshop boot volumes, optional backups, and volumes restored during recovery that you no longer need. Check for additional recovery instances before removing their disks.

1. Open **Compute > Custom images** and delete the imported workshop image when it is no longer needed. If you created your own Object Storage export, remove that workshop object and its pre-authenticated request. Do not delete the workshop owner's shared image.

1. Open the workshop VCN and use **Delete VCN** to review and remove its dependencies. Remove only workshop resources. Check public and private subnets, VNIC attachments, gateways, security lists or NSGs, route tables, DHCP options, and any reserved public IP. The wizard can create unused private-subnet and gateway resources; include them in this check.

1. Ask the tenancy administrator to remove policies and dynamic groups created solely for this workshop after confirming no other resources use them. Remove a dedicated workshop group or compartment only if empty and unused. Keep shared IAM resources.

1. Recheck Compute, storage, images, networking, and OSMH in the workshop region and compartment. Review Cost Analysis later because usage data can arrive after cleanup. Stopping a VM alone does not remove its storage or backups.

    You have completed the tenancy workshop.

## Learn More

- [Getting started with OSMH](https://docs.oracle.com/en-us/iaas/osmh/doc/getstarted.htm)
- [Registering an OCI instance](https://docs.oracle.com/en-us/iaas/osmh/doc/register-oci-instance.htm)
- [Installing individual updates](https://docs.oracle.com/en-us/iaas/osmh/doc/install-updates-instance.htm)
- [Viewing job messages](https://docs.oracle.com/en-us/iaas/osmh/doc/view-job-logs-errors.htm)

## Acknowledgements

- Perside Foster, Principal Solution Engineer, Oracle
- Rosario Spiezia, Principal Sales Consultant, Oracle
- Mitch Dsouza, Principal Presales Consultant, Oracle Cloud Infrastructure Software
- Nick Mader, Global Channel Enablement & Strategy Director, Open Source Solutions, Oracle
- Last Updated By/Date - Perside Foster, Nov 2026
