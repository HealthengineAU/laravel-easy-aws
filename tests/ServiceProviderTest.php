<?php

namespace EasyAws\Tests;

use Aws\Athena\AthenaClient;
use Aws\DynamoDb\DynamoDbClient;
use Aws\Lambda\LambdaClient;
use Aws\Laravel\AwsServiceProvider;
use Aws\S3\S3Client;
use Aws\Sdk;
use Aws\Sns\SnsClient;
use Aws\Sqs\SqsClient;
use EasyAws\Queue\SqsConnector;
use EasyAws\ServiceProvider;
use Illuminate\Queue\Connectors\SqsConnector as LaravelSqsConnector;
use Illuminate\Queue\SqsQueue;
use Orchestra\Testbench\TestCase;

class ServiceProviderTest extends TestCase
{
    private const SQS_CONNECTION = [
        'driver' => 'sqs',
        'prefix' => 'https://sqs.ap-southeast-2.amazonaws.com/123456789012',
        'queue' => 'default',
        'region' => 'ap-southeast-2',
    ];

    public function testMakeLambdaClient()
    {
        $this->assertInstanceOf(LambdaClient::class, $this->app->make(LambdaClient::class));
    }

    public function testMakeS3Client()
    {
        $this->assertInstanceOf(S3Client::class, $this->app->make(S3Client::class));
    }

    public function testMakeSnsClient()
    {
        $this->assertInstanceOf(SnsClient::class, $this->app->make(SnsClient::class));
    }

    public function testMakeSqsClient()
    {
        $this->assertInstanceOf(SqsClient::class, $this->app->make(SqsClient::class));
    }

    public function testSqsClientHasLongPollingTimeout()
    {
        $client = $this->app->make(SqsClient::class);

        $prop = (new \ReflectionClass('Aws\AwsClient'))->getProperty('defaultRequestOptions');
        $prop->setAccessible(true);
        $options = $prop->getValue($client);

        // SQS long-polling waits up to 20s — timeout must not be 5s
        $this->assertSame(60.0, $options['timeout']);
        $this->assertSame(5.0, $options['connect_timeout']);
    }

    public function testClientsUseStandardRetryMode()
    {
        $sdk = new class (['region' => 'ap-southeast-2', 'version' => 'latest']) extends Sdk {
            public array $args = [];

            public function createClient($name, array $args = [])
            {
                $this->args = $args;

                return parent::createClient($name, $args);
            }
        };
        $this->app->instance('aws', $sdk);

        $this->app->make(S3Client::class);

        $this->assertSame(['mode' => 'standard'], $sdk->args['retries']);
    }

    public function testMakeDynamoDbClient()
    {
        $this->assertInstanceOf(DynamoDbClient::class, $this->app->make(DynamoDbClient::class));
    }

    public function testMakeAthenaClient()
    {
        $this->assertInstanceOf(AthenaClient::class, $this->app->make(AthenaClient::class));
    }

    public function testSqsQueueUsesBoundClientFactory()
    {
        $client = new SqsClient(['region' => 'ap-southeast-2', 'credentials' => false]);
        $this->app->instance(SqsConnector::CLIENT_FACTORY, fn (array $config) => $client);
        config(['queue.connections.sqs' => self::SQS_CONNECTION]);

        $this->assertSame($client, $this->app->make('queue')->connection('sqs')->getSqs());
    }

    public function testSqsConnectorBuildsSameQueueAsLaravel()
    {
        $config = self::SQS_CONNECTION + ['suffix' => '-dev', 'after_commit' => true, 'key' => 'k', 'secret' => 's'];

        $ours = (new SqsConnector())->connect($config);
        $laravels = (new LaravelSqsConnector())->connect($config);

        $this->assertSame($this->queueState($laravels), $this->queueState($ours));
    }

    private function queueState(SqsQueue $queue): array
    {
        $state = [];
        foreach ((new \ReflectionClass($queue))->getProperties() as $property) {
            if (!in_array($property->getName(), ['sqs', 'container'], true)) {
                $state[$property->getName()] = $property->getValue($queue);
            }
        }

        return $state;
    }

    protected function getPackageProviders($app)
    {
        return [AwsServiceProvider::class, ServiceProvider::class];
    }
}
