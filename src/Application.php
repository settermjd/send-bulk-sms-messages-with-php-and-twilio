<?php

declare(strict_types=1);

namespace App;

use Laminas\Db\Adapter\Adapter;
use Laminas\Db\Adapter\Driver\ResultInterface;
use Laminas\Db\Sql\Sql;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\App;
use Slim\Factory\AppFactory;
use Twilio\Rest\Client;

/**
 * This class encapsulates the central Slim application,
 * making it easier to create and test.
 */
final class Application
{
    private Adapter $adapter;

    private App $app;

    private Client $twilioClient;

    /** @var array{twilio_phone_number: string} $config */
    private array $config;

    public function __construct(private readonly ContainerInterface $container)
    {
        AppFactory::setContainer($container);

        $this->app          = AppFactory::createFromContainer($container);
        $this->adapter      = $this->app->getContainer()->get(Adapter::class);
        $this->twilioClient = $this->app->getContainer()->get(Client::class);
        $this->config       = $this->app->getContainer()->get('config');
    }

    public function setupRoutes(): void
    {
        $this->app->get('/', [$this, 'handleDefaultRoute']);
    }

    public function run(): void
    {
        $this->app->run();
    }

    private function getRecipients(): ResultInterface
    {
        $sql    = new Sql($this->adapter);
        $select = $sql->select();
        $select
            ->from('recipients')
            ->columns(['phone_number']);
        $statement = $sql->prepareStatementForSqlObject($select);

        return $statement->execute();
    }

    /**
     * This application has a single route.
     */
    public function handleDefaultRoute(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): ResponseInterface {
        $recipients = $this->getRecipients();
        foreach ($recipients as $recipient) {
            $message = $this->twilioClient->messages->create(
                $recipient['phone_number'],
                [
                    "body" => "This is the ship that made the Kessel Run in fourteen parsecs?",
                    "from" => $this->config['twilio_phone_number'],
                ],
            );
        }

        return $response;
    }
}
