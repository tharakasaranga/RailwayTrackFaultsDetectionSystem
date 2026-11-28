# Railway Track Fault Detection System

A Laravel web application with Python-based computer vision for detecting railway-track defects in uploaded videos. The application supports YOLOv8, MobileNet-SSDLite, Faster R-CNN, and ensemble analysis.

## Requirements

- PHP 8.2 or newer, Composer, and the PHP `pdo_mysql` extension
- MySQL
- Node.js and npm
- Python 3.11 recommended
- Access to the trained model checkpoints in the project's Google Drive folder (see [Model weights](#model-weights))

## Setup

Run the commands below from the repository root. Examples use Windows PowerShell.

### 1. Clone the repository

```powershell
git clone https://github.com/tharakasaranga/Railway_track_faults_detection_system.git
cd Railway_track_faults_detection_system
```

### 2. Configure MySQL and install Laravel/frontend dependencies

Start MySQL and create an empty database. For example, in the MySQL client:

```sql
CREATE DATABASE railway_fault_detection CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Create the Laravel environment file and edit the database settings before running migrations:

```powershell
Copy-Item .env.example .env
notepad .env
```

Set these values in `.env`, using your own MySQL username and password:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=railway_fault_detection
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
QUEUE_CONNECTION=database
```

Install the PHP dependencies, generate the app key, and install/build the frontend:

```powershell
composer install
php artisan key:generate
npm install
npm run build
```

### 3. Install Python dependencies

Create the virtual environment under the `python` directory. Laravel's inference service checks this location automatically.

```powershell
py -3.11 -m venv python/.venv
.\python\.venv\Scripts\Activate.ps1
python -m pip install --upgrade pip
python -m pip install -r python/requirements.txt
```

### 4. Download the model weights

Model files are excluded from Git. Download the checkpoints from the shared Google Drive folder and copy each file to the exact destination below. Create the directories if they do not exist; preserve the filenames and capitalization.

**Google Drive:** `<ADD_SHARED_GOOGLE_DRIVE_FOLDER_LINK>`

| Model | Checkpoint filename | Destination from the repository root |
| --- | --- | --- |
| YOLOv8 | `best.pt` | `python/models/best/best.pt` |
| Faster R-CNN | `best_model.pth` | `python/models/fasterRCnn/best_model.pth` |
| MobileNet-SSDLite | `best_mobilenet_ssd.pth` | `python/models/mobileNet/best_mobilenet_ssd.pth` |

Create the destination directories from PowerShell if needed:

```powershell
New-Item -ItemType Directory -Force python/models/best, python/models/fasterRCnn, python/models/mobileNet
```

The three checkpoints above are required for their respective model options and for ensemble analysis. Make sure the Google Drive files are fully downloaded and are not still compressed in an archive.

### 5. Run migrations and seed the database

With MySQL running, the `.env` database settings configured, and the model files in place, run:

```powershell
php artisan migrate --seed
```

The database seeder creates the model-weight records and marks a checkpoint active only when its file exists and is non-empty. Run `php artisan db:seed --class=ModelWeightSeeder` again after adding or replacing weights.

### 6. Start the application and queue worker

Open two terminals in the repository root. Start the Laravel web server in the first:

```powershell
php artisan serve
```

Start the queue worker in the second:

```powershell
php artisan queue:work --queue=default --tries=1 --timeout=0
```

Open [http://localhost:8000](http://localhost:8000). Keep both processes running while using the app; video analysis is queued and will not progress without the worker.

The frontend assets are built during setup. If you are changing frontend code, run `npm run dev` in another terminal.

### Large video uploads

The application supports videos up to 500 MB. `php artisan serve` uses PHP's CLI configuration and does not read the project's `.user.ini`; if uploads exceed your current PHP limits, update the loaded CLI `php.ini` (at least `upload_max_filesize=512M` and `post_max_size=520M`) and restart the server. Also ensure the server machine has enough temporary and storage disk space.

## Model files that are not required

The following local checkpoint files are not part of the three required paths. If present in your `python/models/` folder, they can be handled as follows:

- `python/models/yolo/best.pt` — unused duplicate; the application and evaluator use `python/models/best/best.pt`.
- `python/models/best.pt` — redundant fallback copy. It can be removed as long as `python/models/best/best.pt` is kept.
- `python/models/last.pt` — not required for inference; the copy in the current workspace is empty. The seeder may still create an inactive “Last Checkpoint” database record without a usable checkpoint file.
- `python/models/old/best_old.pt` — optional fastener-specialist checkpoint. Inference loads it automatically when present; remove it only if you do not want that extra specialist behavior.

Keep the three required checkpoint files in the table above. The optional fastener specialist is not required for YOLOv8, Faster R-CNN, MobileNet, or ensemble analysis.

## Optional: evaluate models

To evaluate the checkpoints against a COCO-format test dataset:

```powershell
python python/evaluate_models.py --images path/to/test/images --annotations path/to/instances_test.json
```

The evaluator uses the three paths in the model-weights table by default. Use `--yolo-weights`, `--mobilenet-weights`, or `--fasterrcnn-weights` to override them, and `--device cpu` or `--device cuda` to select the inference device.
