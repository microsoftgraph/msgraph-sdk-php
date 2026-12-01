<?php

namespace Microsoft\Graph\Generated\EscapedPrint\Shares\Item\PullPrintPrinter;

use Microsoft\Kiota\Abstractions\BaseRequestConfiguration;
use Microsoft\Kiota\Abstractions\RequestOption;

/**
 * Configuration for the request such as headers, query parameters, and middleware options.
*/
class PullPrintPrinterRequestBuilderGetRequestConfiguration extends BaseRequestConfiguration 
{
    /**
     * @var PullPrintPrinterRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public ?PullPrintPrinterRequestBuilderGetQueryParameters $queryParameters = null;
    
    /**
     * Instantiates a new PullPrintPrinterRequestBuilderGetRequestConfiguration and sets the default values.
     * @param array<string, array<string>|string>|null $headers Request headers
     * @param array<RequestOption>|null $options Request options
     * @param PullPrintPrinterRequestBuilderGetQueryParameters|null $queryParameters Request query parameters
    */
    public function __construct(?array $headers = null, ?array $options = null, ?PullPrintPrinterRequestBuilderGetQueryParameters $queryParameters = null) {
        parent::__construct($headers ?? [], $options ?? []);
        $this->queryParameters = $queryParameters;
    }

    /**
     * Instantiates a new PullPrintPrinterRequestBuilderGetQueryParameters.
     * @param array<string>|null $expand Expand related entities
     * @param array<string>|null $select Select properties to be returned
     * @return PullPrintPrinterRequestBuilderGetQueryParameters
    */
    public static function createQueryParameters(?array $expand = null, ?array $select = null): PullPrintPrinterRequestBuilderGetQueryParameters {
        return new PullPrintPrinterRequestBuilderGetQueryParameters($expand, $select);
    }

}
