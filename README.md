# AsyncTina4

AsyncTina4 is a lightweight asynchronous PHP server framework designed for building fast, scalable microservices or real-time applications.

## Features

- Asynchronous event-driven PHP server
- PSR-4 autoloading and modular architecture
- Simple API to start, stop, and manage the server
- Supports custom event handlers and extensions

## Installation

```bash
git clone https://github.com/kwanda9700/AsyncTina4.git
cd AsyncTina4
composer install
```

## Usage

Start the server with:
```bash
php async-tina.php
```

You can configure server settings inside async-tina.php or extend functionality by adding your own event handlers in the src/ directory.

## Examples

Here’s a basic example of starting the server programmatically:

```
require 'vendor/autoload.php';

use AsyncTina4\Server;

$server = new Server();
$server->start();
```

Extending AsyncTina4

You can add custom event listeners by extending the core classes in src/. For example:

```
class MyCustomHandler extends \AsyncTina4\EventHandler {
    public function onConnect($connection) {
        // Your code here
    }
}
```

## Troubleshooting

* Ensure PHP has the necessary extensions enabled (e.g., sockets, pcntl).

* Run the server with appropriate permissions.

* Check logs (if implemented) for errors.

## Running Tests

Run PHPUnit tests with:

```bash
vendor/bin/phpunit
```

## Contributing

Contributions are welcome! Please submit pull requests or open issues.

