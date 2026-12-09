#!/usr/bin/env bash
set -Eeuo pipefail

if [[ $# -ne 2 ]]; then
    echo "Usage: $0 <current-image> <previous-image>" >&2
    exit 64
fi

current_image=$1
previous_image=$2

for image in "$current_image" "$previous_image"; do
    if [[ -z "$image" || "$image" == *[[:space:]]* ]]; then
        echo "Image references must be non-empty and contain no whitespace." >&2
        exit 64
    fi
done

if [[ "$current_image" == "$previous_image" ]]; then
    echo "Current and previous image references must differ." >&2
    exit 64
fi

script_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")" && pwd)"
cd "$script_dir"

APP_IMAGE="$previous_image" docker compose pull app queue scheduler
docker compose stop app queue scheduler

if ! APP_IMAGE="$current_image" docker compose run --rm --no-deps \
    -e CONTAINER_ROLE=console app php artisan auth:clear-legacy-reset-tokens; then
    echo "Could not clear legacy password reset tokens. The rollback was stopped." >&2

    if ! APP_IMAGE="$current_image" docker compose up -d app queue scheduler; then
        echo "Could not restart the current image. Start it manually before retrying." >&2
    fi

    exit 1
fi

APP_IMAGE="$previous_image" docker compose up -d --force-recreate app queue scheduler
