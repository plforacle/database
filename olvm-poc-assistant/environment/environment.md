# Build and Verify the OCI Environment

## Introduction

Create the compartment and network for your workshop VM, then verify that you can connect using SSH. Use the same VM throughout the workshop.

### Objectives

- Create or select the workshop compartment.
- Create a virtual cloud network (VCN) and configure SSH access.
- Launch an Oracle Linux VM and verify its operating system.

Estimated Time: 40 minutes

## Task 1: Prepare an SSH key and compartment

1. On your **computer**, open PowerShell or a terminal. If you need a workshop SSH key, run this command and set a passphrase when prompted. Keep the private key on your computer.

    ```bash
    ssh-keygen -t ed25519 -f olvm-workshop-key
    ```

1. In the **OCI Console**, select your workshop region. If an administrator assigned a compartment, use it. Otherwise, open **Identity & Security**, select **Compartments**, open the approved parent, and choose **Create compartment**.
1. Name the compartment `olvm-poc-workshop`, enter a description, and create it. Verify that the compartment appears in the Console. In a shared tenancy, use any unique names your instructor assigns.

## Task 2: Create the virtual cloud network

1. Open **Networking**, then **Virtual Cloud Networks**, and select the workshop compartment.
1. Use the VCN wizard with internet connectivity. Name the network `olvm-workshop-vcn`. Use the displayed CIDRs for a standalone workshop VCN, or use the values your administrator assigns. Confirm the wizard creates a public subnet and a route from that subnet to the internet gateway.
1. Open the public subnet's security list. Locate the stateful TCP ingress rule for destination port `22`. Set its source to your approved public IPv4 address with `/32` appended, or to the SSH source range your administrator provides. Remove any overlapping broad SSH rule on this dedicated lab network. Keep outbound access for package downloads. Leave inbound port `8888` closed.

## Task 3: Launch the Oracle Linux VM

1. Open **Compute**, select **Instances**, and choose **Create instance** in the workshop compartment.
1. Name the VM `olvm-workshop`. Choose an Oracle Linux 9 platform image at release 9.4 or later. Select a shape available to your tenancy. A starting size for the pilot is 1 OCPU and 8 GB memory on a compatible x86 flex shape, such as `VM.Standard.E5.Flex`. Use the image default boot volume size.
1. Select your workshop VCN and its public subnet. Assign a public IPv4 address and upload the public key file `olvm-workshop-key.pub`, or supply the public key you already use.
1. Create the instance. Wait for **Running**, then copy the public IPv4 address from the instance details.

## Task 4: Connect and verify

1. From the **local terminal** and the directory where you saved the private key, replace `INSTANCE_IP` with the address you copied and connect. If you used an existing key, change the path after `-i`.

    ```bash
    ssh -i ./olvm-workshop-key opc@INSTANCE_IP
    ```

1. In the **SSH session**, run:

    ```bash
    hostname
    cat /etc/os-release
    ```

1. Verify that you are on the workshop VM and that the output identifies Oracle Linux 9. Keep the SSH session open for Lab 2.

## Learn More

- [Create a compartment](https://docs.oracle.com/en-us/iaas/Content/Identity/compartments/To_create_a_compartment.htm)
- [Use virtual networking wizards](https://docs.oracle.com/en-us/iaas/Content/Network/Tasks/quickstartnetworking.htm)
- [Launch and connect to an OCI Linux instance](https://docs.oracle.com/en-us/iaas/Content/Compute/tutorials/first-linux-instance/overview.htm)

## Acknowledgements

- The task sequence follows the environment lab in *Migrate Red Hat Enterprise Linux to Oracle Linux*.
