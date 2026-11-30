# Save Your Results and Clean Up

## Introduction

Save your practice session as JSON and export an HTML report. Copy the files to your computer before stopping or removing workshop resources.

### Objectives

- Save a session and export a readable report.
- Reopen a saved session and identify stale observations.
- Stop JupyterLab and clean up the workshop resources you own.

Estimated Time: 20 minutes

## Task 1: Save and export the practice record

1. Open **Checkpoint A > 3 · Review and files**. Click **Save new record**. Copy the full path from the message beneath the panel.
1. Click **Export HTML record**. Copy the second path from the message.
1. Open a **local terminal** in the directory with your SSH key. Replace `INSTANCE_IP` and each `/full/path/` example with the exact paths you copied. The trailing `.` saves each file in the current local directory.

    ```bash
    scp -i ./olvm-workshop-key opc@INSTANCE_IP:/full/path/poc-example.json .
    scp -i ./olvm-workshop-key opc@INSTANCE_IP:/full/path/poc-report-example.html .
    ```

1. Open the downloaded HTML file in your browser. Look for the synthetic evidence and the `R05` blocker you identified in Lab 4.

## Task 2: Reopen your saved record

1. In **3 · Review and files**, select the saved JSON file from **Saved local record** and click **Reopen selected**.
1. Read the message about historical observations. The original results remain available, but current readiness requires a new verification cycle and fresh observations.
1. Click the notebook's **Save** icon if you want to keep any notebook changes. The JSON and HTML files are separate from the notebook.

## Task 3: Stop JupyterLab and manage the VM

1. In the **SSH terminal that started JupyterLab**, press **Ctrl+C**. If asked to confirm shutdown, type `y` and press **Enter**. Wait for the shell prompt.
1. In the separate **local terminal running the tunnel**, press **Ctrl+C**.
1. If you plan to resume, open the workshop VM in the OCI Console, choose **Stop**, and wait for **Stopped**. To resume, start the VM, check its IP address, reopen SSH, and repeat the Lab 2 steps for starting JupyterLab and the tunnel. Rerun the notebook launch cell and reopen the saved record as needed.
1. If you are finished and are authorized to delete your lab resources, confirm your local JSON and HTML copies open. Terminate your workshop VM. Select permanent deletion of the boot volume only if you no longer need anything on that volume. Wait for the instance to terminate.
1. Delete the VCN and its dependent resources only if you created them for this workshop and nothing else uses them. Review the deletion list before confirming. If you created a workshop compartment and no resources remain in it, you can remove it under your tenancy's policy.

## Learn More

- [Stop an OCI instance](https://docs.oracle.com/en-us/iaas/Content/Compute/Tasks/restartinginstance-stop-instance.htm)
- [Terminate an OCI instance](https://docs.oracle.com/en-us/iaas/Content/Compute/Tasks/terminatinginstance.htm)
- [Delete a VCN](https://docs.oracle.com/en-us/iaas/Content/Network/Tasks/delete_vcn.htm)

## Acknowledgements

- Record handling follows the OLVM PoC Assistant's Checkpoint A workflow.
