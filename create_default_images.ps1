# Define the source image path
$sourceImage = "storage\images\default.png"

# Define the directories where we need to copy the default image
$directories = @(
    "storage\images\products",
    "storage\images\categories",
    "storage\images\advs",
    "storage\images\images",
    "storage\images\settlements",
    "storage\images\users",
    "storage\images\admins",
    "storage\images\socials",
    "storage\images\rooms"
)

# Create directories if they don't exist and copy the default image
foreach ($dir in $directories) {
    # Create directory if it doesn't exist
    if (-not (Test-Path $dir)) {
        Write-Host "Creating directory: $dir"
        New-Item -ItemType Directory -Path $dir -Force | Out-Null
    } else {
        Write-Host "Directory already exists: $dir"
    }

    # Copy the default image to the directory
    $destinationPath = Join-Path $dir "default.png"
    if (-not (Test-Path $destinationPath)) {
        Write-Host "Copying default image to: $destinationPath"
        Copy-Item -Path $sourceImage -Destination $destinationPath -Force
    } else {
        Write-Host "Default image already exists in: $destinationPath"
    }
}

# Create the public storage link if it doesn't exist
if (-not (Test-Path "public\storage")) {
    Write-Host "Creating storage link..."
    php artisan storage:link
} else {
    Write-Host "Storage link already exists."
}

Write-Host "Done! Default images have been created in all necessary directories."
