# Define the source image path
$sourceImage = "storage\images\default.png"

# Define the directories where we need to copy the default image
$directories = @(
    "public\storage\images\products",
    "public\storage\images\categories",
    "public\storage\images\advs",
    "public\storage\images\images",
    "public\storage\images\settlements",
    "public\storage\images\users",
    "public\storage\images\admins",
    "public\storage\images\socials",
    "public\storage\images\rooms"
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

Write-Host "Done! Default images have been copied to public storage directories."
