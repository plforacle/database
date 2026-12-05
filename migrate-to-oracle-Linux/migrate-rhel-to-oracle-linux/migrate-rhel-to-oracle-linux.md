# Migrate to Oracle Linux

## Introduction

After completing the readiness checks and dry run in Lab 4, convert the RHEL VM to Oracle Linux 9.8. The script replaces distribution release packages, configures Oracle repositories, replaces packages with Oracle builds, installs Oracle Linux RHCK, and writes migration reports.

The VM remains the same OCI instance. Its operating-system identity, repositories, packages, and kernel change.

### Objectives

In this lab, you will:

- Execute a same-major-version in-place migration.
- Review package and repository changes.
- Reboot into an Oracle Linux RHCK.
- Verify SSH and the original Apache page after the reboot.
- Confirm that Shipment Tracker can read the existing Packed event and save a new Dispatched event.

Estimated Time: 40 minutes


### Prerequisites

- Complete [Lab 4: Assess Readiness and Protect the Source](../workshops/tenancy/index.html?lab=migration-readiness#Introduction), including a successful dry run and review of the proposed package changes. Resolve any reported errors before continuing.
- Choose the recovery path described in Lab 4. If you created a boot-volume backup, confirm that it is Available and restart Apache before continuing.
- Use the same RHEL workshop VM with working internet access, SSH access, and sudo privileges. Confirm that Apache serves `MIGRATION_WORKLOAD_OK`.
- Keep the Shipment Tracker URL and the displayed UTC time and numeric `Packed` value for order 1042 from Lab 2. Leave the shipment Packed until Task 4.
- Keep the verified migration script from Lab 4 in `$HOME/ol-migration`. Use that pinned script for this lab.

## Task 1: Execute the migration

1. Start the migration to Oracle Linux 9.8 and select RHCK:

    ```bash
    <copy>
    cd "$HOME/ol-migration"
    sudo ./migrate-to-oracle-linux.sh \
      -y \
      --target-version 9.8 \
      --kernel rhck
    </copy>
    ```

    The operation changes repositories, distribution packages, and the installed kernel. Do not close the SSH session while the command is running.

1. Follow the migration output. The [script documentation](https://github.com/oracle/migrate-to-ol/blob/main/README-migrate-to-oracle-linux.md) describes the main operations:

    - Check the source, target, RPM database, and running kernel.
    - Record the starting OS, repositories, and installed packages.
    - Configure Oracle repositories and replace the distribution release packages.
    - Replace packages with Oracle builds. This same-release migration uses exact package matches where available and nearest-release replacements where needed.
    - Install the selected RHCK kernel, set the boot default, and write the final reports.

    This workshop uses the script version verified in Lab 4. The current repository documentation can describe newer versions.

1. Check the completion result. Continue only after the script reports `Migration completed.` If it reports an error, keep the displayed log path and review it with the workshop owner before retrying. The documentation explains the migration modes and report files; use the log from your run to identify the failed operation.

1. At successful completion, find the **State:** and **Log:** lines in the summary below `Migration completed.` Copy and save the complete path after each label in your workshop notes. You will use the **State:** directory in Task 2.

    ![Migration completes and displays its State directory and log path.](images/migration-complete-state-log.png "Migration completes and displays its State directory and log path.")

    When the script displays `Reboot into Oracle Linux when ready:`, first complete Task 2 below. Reboot in Task 3.

## Task 2: Inspect the converted system before reboot

1. Verify that the installed user space identifies as Oracle Linux:

    ```bash
    <copy>
    cat /etc/os-release
    rpm -q oraclelinux-release oraclelinux-release-el9
    </copy>
    ```

1. Verify Oracle repositories:

    ```bash
    <copy>
    sudo dnf repolist --enabled
    </copy>
    ```

1. Inspect installed Oracle Linux kernel packages and the default kernel:

    ```bash
    <copy>
    rpm -qa 'kernel*' | sort
    sudo grubby --default-kernel
    </copy>
    ```

    The selected Oracle RHCK build may differ from the source RHEL kernel, including a lower release suffix. Verify that it is installed and selected for boot; the running kernel is checked after reboot.

1. Open and read the migration HTML report:

    **Prepare the reports on the VM.** In your existing SSH session, run each prompt separately. Paste the full directory following **State:** from the indicated run and press Enter.

    First, enter the completed migration directory from Lab 5, Task 1:

    ```bash
    <copy>
    read -r -p 'Completed migration State directory: ' RUN_DIR
    </copy>
    ```

    Next, enter the dry-run directory from Lab 4:

    ```bash
    <copy>
    read -r -p 'Lab 4 dry-run State directory: ' DRY_RUN_DIR
    </copy>
    ```

    Check that the directories are different and all five source files exist, then copy the reports:

    ```bash
    <copy>
    (
      set -e
      if [[ -z "$RUN_DIR" || -z "$DRY_RUN_DIR" || "$RUN_DIR" -ef "$DRY_RUN_DIR" ]]; then
        echo 'Enter two different State directories.' >&2
        exit 1
      fi
      migration_reports=(
        "$RUN_DIR/migration-rpm-map.html"
        "$RUN_DIR/reinstalled-oracle-exact.html"
        "$RUN_DIR/reinstalled-oracle-nearest.html"
        "$RUN_DIR/not-reinstalled-oracle.html"
      )
      dry_report="$DRY_RUN_DIR/migration-rpm-map.html"
      for report in "${migration_reports[@]}" "$dry_report"; do
        if ! sudo test -f "$report"; then
          printf 'Missing report: %s\n' "$report" >&2
          exit 1
        fi
      done
      dest="$HOME/ol-migration-reports"
      mkdir -p "$dest"
      sudo install -m 0644 "${migration_reports[@]}" "$dest/"
      sudo install -m 0644 "$dry_report" "$dest/dry-run-rpm-map.html"
      printf 'Copied five reports to %s\n' "$dest"
    )
    </copy>
    ```

    Continue when you see `Copied five reports`. If you see a missing report or directory error, check the paths against the two run summaries and repeat the prompts.

    **Download the reports to your computer.** Open a second terminal on your **local computer**. Run the following command there, replacing `<public-ip>` with your VM's public IP:

    ```bash
    <copy>
    scp -i ~/.ssh/ol-migrate -r cloud-user@<public-ip>:~/ol-migration-reports "./"
    </copy>
    ```

    **Open and compare the reports.** In the **local browser**, press **Ctrl+O** and open `migration-rpm-map.html` from the downloaded `ol-migration-reports` folder. Open `dry-run-rpm-map.html` in another tab. Compare the completed changes to Apache and PHP packages with the dry-run plan. Ask the workshop owner about unfamiliar exceptions before continuing.

    The other HTML reports provide more detail when needed:

    | Reference report | Contents |
    | --- | --- |
    | `reinstalled-oracle-exact.html` | Packages reinstalled with exact Oracle matches. |
    | `reinstalled-oracle-nearest.html` | Packages replaced with a different Oracle release. |
    | `not-reinstalled-oracle.html` | Packages that were not reinstalled from Oracle repositories. |

    See the [report documentation](https://github.com/oracle/migrate-to-ol/blob/main/README-migrate-to-oracle-linux.md) for details. Return to your existing SSH session and continue to Task 3.

## Task 3: Reboot into Oracle Linux RHCK

1. Reboot the VM:

    ```bash
    <copy>
    sudo reboot
    </copy>
    ```

1. Wait for the VM to finish rebooting and accept SSH connections again. A Running status alone does not prove SSH is ready.

1. Reconnect using the same public IP, SSH private key, and `cloud-user` account:

    ```bash
    <copy>
    ssh -i ~/.ssh/ol-migrate cloud-user@<public-ip>
    </copy>
    ```

1. Confirm the operating system and running kernel:

    ```bash
    <copy>
    cat /etc/os-release
    uname -r
    rpm -qf "/boot/vmlinuz-$(uname -r)" --qf '%{NAME} %{VERSION}-%{RELEASE} %{VENDOR}\n'
    </copy>
    ```

    Expected results:

    - `ID="ol"`
    - `VERSION_ID="9.8"`
    - The running kernel package vendor identifies Oracle.
    - The kernel name does not contain `uek` on the core RHCK path.

    The exact kernel build can vary. The vendor and RHCK checks establish the selected boot path; do not require the pre-migration kernel version string to stay unchanged.

1. Open `http://<public-ip>/` in your browser and confirm the page still displays `MIGRATION_WORKLOAD_OK`.

    ![The public workshop page still displays MIGRATION_WORKLOAD_OK after migration and reboot into Oracle Linux.](images/application-after-migration.png "The public workshop page still displays MIGRATION_WORKLOAD_OK after migration and reboot into Oracle Linux.")

    If the page is unavailable, keep the migration log and ask the workshop owner to investigate before continuing.

## Task 4: Verify existing shipment history and save a dispatch

1. In the new VM SSH session, check the services and read the saved order before reopening Shipment Tracker:

    ```bash
    <copy>
    systemctl is-active httpd php-fpm
    sudo cat /var/www/relay/data/1042.json
    </copy>
    ```

    Both services should report `active`. The saved record should contain the same numeric `Packed` value you recorded in Lab 2, with no `Dispatched` event yet. If the file is missing, the value differs, or a service is inactive, stop and review the result with the workshop owner. Opening the app with a missing record can create a fresh order 1042 and obscure the missing history.

1. From the same workstation and network you used in Lab 2, open the direct Shipment Tracker URL saved in your notes, `http://<public-ip>/shipment/?order=1042`. Confirm that order **1042** shows **Packed** and the same UTC timestamp in **Shipment history**. This verifies that the app can read the event saved on RHEL.

1. Select **Mark as dispatched**, then refresh the page. Confirm that the order shows **Dispatched** and that **Shipment history** shows the new **Dispatched** event and the original **Packed** event with its unchanged timestamp. Record both UTC timestamps in your workshop notes. This verifies that the app can save and reload a new event on Oracle Linux.

    Continue to Lab 6 to explore Ksplice on the same VM.

## Learn More

- [Migration script documentation](https://github.com/oracle/migrate-to-ol/blob/main/README-migrate-to-oracle-linux.md)
- [Managing kernels and system boot on Oracle Linux](https://docs.oracle.com/en-us/iaas/oracle-linux/boot/boot-about-system-boot-kernels.htm)
- [Oracle Linux 9 package repositories](https://yum.oracle.com/oracle-linux-9.html)

## Acknowledgements

- Perside Foster, Principal Solution Engineer, Oracle
- Rosario Spiezia, Principal Sales Consultant, Oracle
- Mitch Dsouza, Principal Presales Consultant, Oracle Cloud Infrastructure Software
- Nick Mader, Global Channel Enablement & Strategy Director, Open Source Solutions, Oracle
- Last Updated By/Date - Perside Foster, Nov 2026
