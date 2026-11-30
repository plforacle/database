# Need Help?

## Introduction

Use this page to recover from common setup and notebook problems. Start with the lab and task where you last saw the expected result.

### Objectives

- Identify whether the problem is in OCI access, the SSH connection, Python, or the notebook.
- Recover your practice session from a saved record.

Estimated Time: 5 to 15 minutes as needed

## Task 1: Check OCI access and the SSH connection

1. If the compartment or network is missing, confirm your tenancy, region, and active compartment in the OCI Console. Ask your administrator to confirm permissions if the resource is still unavailable.
1. If SSH times out, verify that the VM is **Running**, the IP address is current, and the public subnet routes to the internet gateway. Confirm that the TCP 22 ingress rule includes your current public IPv4 address.
1. If SSH reports `Permission denied (publickey)`, use `opc` and the private key matching the public key configured at launch.

## Task 2: Restore the browser and notebook controls

1. If the browser cannot connect, check that JupyterLab is running in the server SSH terminal and the tunnel is active in the second terminal. Browse to `http://127.0.0.1:8888/lab`. If local port 8888 is busy, use `-L 127.0.0.1:8889:127.0.0.1:8888` and browse to local port 8889.
1. If `jupyter` is missing or pip cannot install the required `ipykernel`, check the explicitly versioned Python with `~/olvm-env/bin/python --version`. Use the full paths in Lab 2 and Lab 3. The installation expects the Python 3.12 virtual environment.
1. If **OLVM PoC** is absent from the kernel menu, rerun the kernel registration command in Lab 3 and refresh the page.
1. If the notebook displays `Tab(children=...)`, rerun the slider check in Lab 2. Confirm that JupyterLab and the **OLVM PoC** kernel use `~/olvm-env`. Restart JupyterLab from that environment if needed.
1. If you see `Error displaying widget: model not found` after restarting JupyterLab or the VM, select the notebook's launch cell and click **Run** to recreate the controls. Use **Review and files** to reopen the JSON record you saved.

## Task 3: Get workshop assistance

1. If the issue continues, share the lab and task number, your expected result, and the relevant error text with your instructor or the workshop help contact. Omit private keys, Jupyter tokens, and customer records.

## Acknowledgements

- The troubleshooting checks reflect the OCI and JupyterLab setup used in this workshop.
