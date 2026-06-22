<?php

namespace Alex\NovaPoshta\Console\Command;

use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Input\InputOption;

class UpdateNpOffices extends \Symfony\Component\Console\Command\Command
{
    public function __construct(
        \Alex\NovaPoshta\Model\Warehouse $warehouse,
        \Alex\NovaPoshta\Model\ApiClient\NovaPoshtaApi2 $np,
        string $name = null,
    ) {
        $this->warehouse = $warehouse;
        $this->np = $np;

        parent::__construct($name);
    }

    protected function configure()
    {
        $this->setName('np:offices:update')
            ->setDescription('Update all offices');

        parent::configure();
    }

    public function execute(InputInterface $input, OutputInterface $output)
    {
        $cities = $this->np->getCities() ?? [];
        $cities = $cities['data'] ?? [];
        $timeStart = microtime(true);

        foreach ($cities as $city) {
            $cityRef = $city['Ref'];
            $timeStartCity = microtime(true);
            $output->writeln('<info>Start for ' . $city['Description'] . '</info>');

            try {
                $this->warehouse->setOfficesByCityRef($cityRef);
            } catch (\Exception $exception) {
                $output->writeln('<info>Error for ' . $city['Description'] . '</info>');
                print_r($exception->getMessage());
                continue;
            }
            $timeEndCity = microtime(true);
            $output->writeln('<info>End for ' . $city['Description'] . ' : ' . round(($timeEndCity - $timeStartCity)) . ' sec </info>');
        }

        $timeEnd = microtime(true);

        $output->writeln('<info>Time, sec ' . round(($timeEnd - $timeStart)) . '</info>');
    }
}
