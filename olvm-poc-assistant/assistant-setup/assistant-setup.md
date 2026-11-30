# Set Up the OLVM PoC Assistant

## Introduction

Copy the workshop project to the VM, install its dependencies in the JupyterLab environment, and open the interactive notebook.

### Objectives

- Transfer and extract the full project archive.
- Install the project's Python requirements and register its kernel.
- Open the workbook and verify the seven workflow tabs.

Estimated Time: 20 minutes

## Task 1: Transfer and extract the project

1. In JupyterLab, open the **File Browser** and navigate to its root folder. Click **Upload Files** and choose the workshop archive, `OLVM_PoC_Assistant-main.zip`, supplied by your workshop owner.
1. Open **File > New > Terminal** in JupyterLab. This terminal runs on the VM. Extract the archive and confirm the expected files are present.

    ```bash
    cd ~/olvm-workshop
    unzip OLVM_PoC_Assistant-main.zip
    cd OLVM_PoC_Assistant-main
    ls notebooks/olvm_poc_assistant.ipynb notebooks/requirements.txt notebooks/host_maintenance_ui.py
    ```

1. If the archive extracted under a different folder name, use the name shown by `unzip` in the `cd` command. Keep the notebook and its Python helpers together.

## Task 2: Install requirements and register the kernel

1. In the **JupyterLab Terminal**, from the project root, run:

    ```bash
    ~/olvm-env/bin/python -m pip install -r notebooks/requirements.txt
    ~/olvm-env/bin/python -m pip check
    ~/olvm-env/bin/python -m ipykernel install --user --name olvm-poc --display-name 'OLVM PoC'
    ```

1. Wait for the `Installed kernelspec` confirmation. Refresh the browser tab if the new kernel does not appear.

## Task 3: Start the interactive assistant

1. In the JupyterLab file browser, open the extracted project folder, then `notebooks/olvm_poc_assistant.ipynb`.
1. Click the kernel name in the upper right of the notebook, choose **OLVM PoC**, and confirm.
1. Select the code cell below **Start the interactive readiness workflow** and click the **Run** button in the notebook toolbar.
1. Verify that the seven workflow tabs appear. Open **Checkpoint A** and confirm that **1 · Plan** has a **Deployment** dropdown. An initial readiness status of **Readiness not established** is expected before observations are loaded.

## Acknowledgements

- The notebook startup and dependency steps come from the OLVM PoC Assistant project.
