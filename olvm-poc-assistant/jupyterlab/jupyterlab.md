# Install and Access JupyterLab

## Introduction

Install JupyterLab and its widget support inside a Python virtual environment on the VM. Use SSH forwarding to reach the server from your browser.

### Objectives

- Install and verify the Python version used for the workshop.
- Start JupyterLab and connect through an SSH tunnel.
- Run a code cell and verify that an interactive widget displays.

Estimated Time: 25 minutes

## Task 1: Install Python and JupyterLab

1. In the **SSH session** from Lab 1, install Python 3.12, its package manager, and the ZIP extraction tool.

    ```bash
    sudo dnf install -y python3.12 python3.12-pip unzip
    python3.12 --version
    ```

1. Create the workspace and install JupyterLab and widgets into one virtual environment.

    ```bash
    mkdir -p ~/olvm-workshop
    python3.12 -m venv ~/olvm-env
    ~/olvm-env/bin/python -m pip install 'jupyterlab>=4,<5' 'ipywidgets>=8.1,<9'
    ~/olvm-env/bin/python -m pip check
    ~/olvm-env/bin/jupyter lab --version
    ```

1. Confirm that `pip check` reports no broken requirements and that the JupyterLab version is `4.x`.

## Task 2: Start JupyterLab and open the tunnel

1. In the **SSH session**, start JupyterLab. Keep this terminal open while you use the notebook.

    ```bash
    ~/olvm-env/bin/jupyter lab --no-browser --ip=127.0.0.1 --port=8888 --ServerApp.port_retries=0 --ServerApp.terminals_enabled=True --ServerApp.root_dir=/home/opc/olvm-workshop
    ```

1. Open a **second terminal on your computer**. From the directory containing your SSH key, replace `INSTANCE_IP` with the VM's public IPv4 address and open the tunnel. This terminal stays open and usually prints nothing after connecting.

    ```bash
    ssh -i ./olvm-workshop-key -N -o ExitOnForwardFailure=yes -L 127.0.0.1:8888:127.0.0.1:8888 opc@INSTANCE_IP
    ```

1. On your computer, open `http://127.0.0.1:8888/lab`. If JupyterLab asks you to sign in, copy the token from the **server terminal** into the login form. Keep the token private.

## Task 3: Test the kernel and widget display

1. In JupyterLab, create a temporary **Python 3** notebook. Run this cell using the **Run** button in the notebook toolbar.

    ```python
    import sys
    from IPython.display import display
    from ipywidgets import IntSlider

    print(sys.executable)
    display(IntSlider(description="Test"))
    ```

1. Verify the interpreter is under `/home/opc/olvm-env/bin/`. Drag the slider to confirm that it responds. If the cell prints widget text or an error, see **Need Help?** before continuing to Lab 3.

## Learn More

- [Install Python on Oracle Linux 9](https://docs.oracle.com/en/operating-systems/oracle-linux/9/python/python-InstallingPython.html)
- [Install JupyterLab](https://jupyterlab.readthedocs.io/en/stable/getting_started/installation.html)
- [Install widget support](https://ipywidgets.readthedocs.io/en/latest/user_install.html)

## Acknowledgements

- The setup uses the OLVM PoC Assistant project's notebook dependencies and Jupyter's widget installation guidance.
