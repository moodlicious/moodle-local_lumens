# Installation

## Requirements

- Moodle 5.1.1+ (2025100601)
- PHP 8.3+

## Install

1. Copy `local/lumens/` to your Moodle `local/` directory.
2. Visit Site admin > Notifications to install.

## Settings

Site admin > Plugins > Local plugins > Lumens:

| Setting       | Description                                                   |
| ------------- | ------------------------------------------------------------- |
| Enable Lumens | Turns on the flashlight effect for all users with permission. |

## Capability

| Capability         | Default                | Description                     |
| ------------------ | ---------------------- | ------------------------------- |
| `local/lumens:use` | Allow (user archetype) | Who sees the flashlight effect. |

Uncheck this role capability for users who should see normal page.
