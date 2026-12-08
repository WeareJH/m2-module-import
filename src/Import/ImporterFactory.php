<?php

namespace Jh\Import\Import;

use Jh\Import\Archiver\Factory;
use Jh\Import\Locker\Locker;
use Jh\Import\Output\Factory as OutputFactory;
use Jh\Import\Progress\Factory as ProgressFactory;
use Jh\Import\Progress\CliProgress;
use Jh\Import\Report\ReportFactory;
use Jh\Import\Source\Source;
use Jh\Import\Specification\ImportSpecification;
use Jh\Import\Writer\Writer;
use Magento\Framework\App\State;
use Magento\Framework\Indexer\IndexerRegistry;
use Magento\Framework\ObjectManagerInterface;

/**
 * @author Aydin Hassan <aydin@wearejh.com>
 */
class ImporterFactory
{
    /**
     * @var ReportFactory
     */
    private $reportFactory;

    /**
     * @var Factory
     */
    private $archiverFactory;

    /**
     * @var State
     */
    private $appState;

    /**
     * @var Locker
     */
    private $locker;

    /**
     * @var IndexerRegistry
     */
    private $indexerRegistry;

    /**
     * @var ProgressFactory
     */
    private $progressFactory;

    /**
     * @var OutputFactory
     */
    private $outputFactory;

    /**
     * @var ObjectManagerInterface
     */
    private $objectManager;

    public function __construct(
        ReportFactory $reportFactory,
        Factory $archiverFactory,
        State $appState,
        Locker $locker,
        IndexerRegistry $indexerRegistry,
        ProgressFactory $progressFactory,
        OutputFactory $outputFactory,
        ObjectManagerInterface $objectManager
    ) {
        $this->reportFactory = $reportFactory;
        $this->archiverFactory = $archiverFactory;
        $this->appState = $appState;
        $this->locker = $locker;
        $this->indexerRegistry = $indexerRegistry;
        $this->progressFactory = $progressFactory;
        $this->outputFactory = $outputFactory;
        $this->objectManager = $objectManager;
    }

    public function create(Source $source, ImportSpecification $specification, Writer $writer): Importer
    {
        return $this->objectManager->create(Importer::class, [
            'source' => $source,
            'importSpecification' => $specification,
            'writer' => $writer,
            'reportFactory' => $this->reportFactory,
            'archiverFactory' => $this->archiverFactory,
            'locker' => $this->locker,
            'indexer' => new Indexer($this->indexerRegistry, $this->outputFactory->get()),
            'progress' => $this->progressFactory->get(),
        ]);
    }
}
