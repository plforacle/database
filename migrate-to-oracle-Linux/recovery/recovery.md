# Recover the Workshop Environment

## Introduction

Use this guide when a readiness check fails, SSH stops working, a kernel does not boot, or you need to rebuild the disposable VM. It does not replace a production recovery plan.

Estimated Time: 15-45 minutes, depending on the recovery path.

### Objectives

- Preserve evidence before retrying or rebuilding.
- Recover the prepared baseline or an optional backup.
- Recheck the OS, kernel, SSH, and application before continuing.

## Task 1: Preserve evidence and identify the failure

1. Record the failed command, error, current lab and task, VM OCID, region, and compartment. Save the migration log and State directory when accessible. Keep the completed migration reports separate from dry-run reports.

1. If a dry run fails, resolve its stated cause before conversion. Check RHEL 9.8 on x86\_64, the running and default kernel, free disk space, RPM database, and Oracle repository connectivity. Do not bypass a failed readiness check or substitute an unverified migration script.

1. If SSH fails, verify that the instance is Running, its current public IP, your matching private key and `cloud-user`, the subnet route, and TCP port 22 ingress from your workstation's current public IPv4 address (`/32`). Never share your private key to troubleshoot access.

1. If conversion appears interrupted, inspect its existing log and state before retrying. Do not launch a second conversion while the first is running. For this disposable VM, a clean rebuild is the simplest baseline if recovery is uncertain.

## Task 2: Rebuild from the prepared image

1. Download any accessible results first. Rebuilding discards all changes since the prepared image was captured. Confirm that the available custom image is the workshop's prepared RHEL 9.8 Apache image.

1. Keep the failed VM stopped for inspection only if needed. Launch a replacement from the prepared image using Lab 1, the workshop VCN, 1 OCPU, 12 GB RAM, and your public SSH key. A temporary second VM needs additional quota and incurs cost.

1. Record the replacement instance name, OCID, and public IP. Verify its SSH host fingerprint through an approved channel. A new VM has a new host key. Update your local notes and connection commands.

1. Repeat Lab 1's RHEL identity, Apache, application marker, and registration-cleanup checks. Redeploy Shipment Tracker in Lab 2, then repeat the required labs through the point where you stopped. Shipment records created on the original VM need a separate saved copy to be restored after a rebuild. A rebuilt RHEL VM must be migrated again before completing Ksplice, UEK, and OSMH.

1. Include both the failed and replacement resources in cleanup. Do not terminate a VM containing results you still need until those results have been saved.

## Task 3: Restore an optional boot-volume backup

1. Use this path only if Lab 4 created a backup that reached Available. Record its timestamp and confirm it belongs to the workshop VM. Restoring a pre-migration backup returns the system to its earlier state.

1. Open **Block Storage > Boot volume backups** in the correct region and compartment. Select the recorded backup and choose **Restore boot volume**. Select a compatible availability domain, name the restored volume, and wait until it is Available.

1. Open the restored boot volume and create an instance from it using the compatible workshop shape and networking. Supply your public SSH key if the launch workflow offers that option. Otherwise use the key already present in the restored backup. Record the new instance's public IP and OCID.

1. Confirm SSH, `/etc/os-release`, the running and default kernel, Apache, and `MIGRATION_WORKLOAD_OK`. Start Apache if it was stopped when the backup was taken. Continue from the lab matching the restored state; do not assume the migration or OSMH registration is still complete.

1. Keep both the backup and restored volume in the resource inventory. Delete them during cleanup when no longer needed. Restoring does not remove the original failed VM or volume.

## Task 4: Handle kernel and OSMH failures

1. If the UEK boot fails and you have serial-console access, use the boot menu to select the retained working Oracle RHCK entry. Review [instance console connections](https://docs.oracle.com/en-us/iaas/Content/Compute/References/serialconsole.htm) with your administrator before creating a connection. Console access requires additional IAM permissions. Do not remove a known working kernel while diagnosing.

1. If console recovery is unavailable, rebuild from the prepared image or restore the optional backup. Repeat the appropriate labs and verify the application before continuing.

1. If OSMH registration fails, confirm the region, compartment, dynamic-group rule, policies, Oracle Cloud Agent version, plugin state, and Oracle Linux 9 x86\_64 profile. Check outbound DNS and HTTPS. Save plugin and work-request errors before retrying. Do not report success until the instance is Active and inventory appears.

1. A Ksplice no-updates result does not prove patches were applied. Save the outcome and ask the workshop owner to review supported-kernel and patch availability. Do not remove patches or weaken signature checks to manufacture a successful test.

## Learn More

- [Restore a boot-volume backup](https://docs.oracle.com/en-us/iaas/Content/Block/Tasks/create-restore-bv-boot-volume-backup.htm)
- [Boot-volume backups and restore](https://docs.oracle.com/en-us/iaas/Content/Block/Concepts/bootvolumebackups.htm)
- [Instance console connections](https://docs.oracle.com/en-us/iaas/Content/Compute/References/serialconsole.htm)
- [OSMH registration](https://docs.oracle.com/en-us/iaas/osmh/doc/register-oci-instance.htm)

## Acknowledgements

- Perside Foster, Principal Solution Engineer, Oracle
- Rosario Spiezia, Principal Sales Consultant, Oracle
- Mitch Dsouza, Principal Presales Consultant, Oracle Cloud Infrastructure Software
- Nick Mader, Global Channel Enablement & Strategy Director, Open Source Solutions, Oracle
- Last Updated By/Date - Perside Foster, Nov 2026
