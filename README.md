# Railway Track Fault Detection System

A Laravel web application with Python-based computer vision for detecting railway-track defects in uploaded videos. The application supports YOLO, MobileNet-SSDLite, Faster R-CNN, and ensemble analysis.

## Requirements

- PHP 8.2 or newer and Composer
- Node.js and npm
- Python 3.11 recommended
- The trained model checkpoint files from the project's Google Drive folder (see [Model weights](#model-weights))

## Setup

Run these commands from the repository root.

1. Make sure the SQLite database file exists, then install the Laravel and frontend dependencies, create the local environment file, generate its app key, run migrations, and build frontend assets:

   ```powershell
   if (-not (Test-Path database/database.sqlite)) {
       New-Item -ItemType File -Path database/database.sqlite | Out-Null
   }
   composer run setup
   ```

   If you need to do this manually, first create the SQLite file if it is missing, copy `.env.example` to `.env`, then run `composer install`, `php artisan key:generate`, `php artisan migrate`, `npm install`, and `npm run build`.

2. Create and activate a Python virtual environment, then install the inference dependencies:

   ```powershell
   py -3.11 -m venv python/.venv
   .\python\.venv\Scripts\Activate.ps1
   python -m pip install --upgrade pip
   python -m pip install -r python/requirements.txt
   ```

   Laravel automatically looks for this virtual environment at `python/.venv`.

3. Download and place the model weights as described below, then register them in the database:

   ```powershell
   php artisan db:seed --class=ModelWeightSeeder
   ```

   Run this seeder again if you add or replace weights so their database records and availability are refreshed.

4. Start the application:

   ```powershell
   composer run dev
   ```

   Open [http://localhost:8000](http://localhost:8000). This command starts the web server, queue worker, log viewer, and Vite development server. Keep it running while using the app; video analysis is processed by the queue worker.

## Model weights

Model checkpoints are excluded from Git. Download them from the project's Google Drive folder:

**Google Drive:** `<ADD_SHARED_GOOGLE_DRIVE_FOLDER_LINK>`

Make sure your Google account has permission to access the folder. Download each checkpoint and copy the file itself (not just its containing archive) to the exact path below. Create any missing directories and preserve the filenames and capitalization:

| Model | Downloaded filename | Destination from the repository root |
| --- | --- | --- |
| YOLO (required) | `best.pt` | `python/models/best/best.pt` |
| MobileNet-SSDLite (required for its model option and ensemble) | `best_mobilenet_ssd.pth` | `python/models/mobileNet/best_mobilenet_ssd.pth` |
| Faster R-CNN (required for its model option and ensemble) | `best_model.pth` | `python/models/fasterRCnn/best_model.pth` |
| Fastener specialist (optional) | `best_old.pt` | `python/models/old/best_old.pt` |

For example, from PowerShell at the repository root, create the destination directories before copying files:

```powershell
New-Item -ItemType Directory -Force python/models/best, python/models/mobileNet, python/models/fasterRCnn, python/models/old
```

The YOLO, MobileNet, and Faster R-CNN weights are needed for ensemble analysis. The fastener specialist is optional. If provided, it is loaded automatically during inference. The seeder registers the available YOLO, MobileNet, and Faster R-CNN checkpoints; missing or empty files are marked unavailable.

## Optional: evaluate models

To evaluate the checkpoints against a COCO-format test dataset:

```powershell
python python/evaluate_models.py --images path/to/test/images --annotations path/to/instances_test.json
```

The evaluator uses the model paths in the table by default. Use `--yolo-weights`, `--mobilenet-weights`, or `--fasterrcnn-weights` to override them, and `--device cpu` or `--device cuda` to select the inference device.