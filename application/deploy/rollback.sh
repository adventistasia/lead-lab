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

persist_app_image() {
    local env_file="$script_dir/.env"
    local temp_file

    if ! temp_file="$(mktemp "$script_dir/.env.XXXXXX")"; then
        return 1
    fi

    if [[ -f "$env_file" ]]; then
        if ! awk -v image="$previous_image" '
            BEGIN { updated = 0 }
            /^[[:space:]]*(export[[:space:]]+)?APP_IMAGE[[:space:]]*=/ {
                if (!updated) {
                    print "APP_IMAGE=" image
                    updated = 1
                }
                next
            }
            { print }
            END {
                if (!updated) print "APP_IMAGE=" image
            }
        ' "$env_file" > "$temp_file"; then
            rm -f -- "$temp_file"
            return 1
        fi
    elif ! printf 'APP_IMAGE=%s\n' "$previous_image" > "$temp_file"; then
        rm -f -- "$temp_file"
        return 1
    fi

    if ! mv -f -- "$temp_file" "$env_file"; then
        rm -f -- "$temp_file"
        return 1
    fi
}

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

if ! persist_app_image; then
    echo "Services started on the previous image, but APP_IMAGE could not be saved to .env." >&2
    exit 1
fi
