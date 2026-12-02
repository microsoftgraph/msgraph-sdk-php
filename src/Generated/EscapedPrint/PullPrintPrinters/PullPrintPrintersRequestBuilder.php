<?php

namespace Microsoft\Graph\Generated\EscapedPrint\PullPrintPrinters;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Generated\EscapedPrint\PullPrintPrinters\Count\CountRequestBuilder;
use Microsoft\Graph\Generated\EscapedPrint\PullPrintPrinters\Item\PullPrintPrinterItemRequestBuilder;
use Microsoft\Graph\Generated\Models\ODataErrors\ODataError;
use Microsoft\Graph\Generated\Models\PullPrintPrinter;
use Microsoft\Graph\Generated\Models\PullPrintPrinterCollectionResponse;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to manage the pullPrintPrinters property of the microsoft.graph.print entity.
*/
class PullPrintPrintersRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Provides operations to count the resources in the collection.
    */
    public function count(): CountRequestBuilder {
        return new CountRequestBuilder($this->pathParameters, $this->requestAdapter);
    }
    
    /**
     * Provides operations to manage the pullPrintPrinters property of the microsoft.graph.print entity.
     * @param string $pullPrintPrinterId The unique identifier of pullPrintPrinter
     * @return PullPrintPrinterItemRequestBuilder
    */
    public function byPullPrintPrinterId(string $pullPrintPrinterId): PullPrintPrinterItemRequestBuilder {
        $urlTplParams = $this->pathParameters;
        $urlTplParams['pullPrintPrinter%2Did'] = $pullPrintPrinterId;
        return new PullPrintPrinterItemRequestBuilder($urlTplParams, $this->requestAdapter);
    }

    /**
     * Instantiates a new PullPrintPrintersRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/print/pullPrintPrinters{?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get a list of the pullPrintPrinter objects and their properties in the tenant.
     * @param PullPrintPrintersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PullPrintPrinterCollectionResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/print-list-pullprintprinters?view=graph-rest-1.0 Find more info here
    */
    public function get(?PullPrintPrintersRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PullPrintPrinterCollectionResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Create a new pullPrintPrinter object asynchronously.
     * @param PullPrintPrinter $body The request body
     * @param PullPrintPrintersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<PullPrintPrinter|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/print-post-pullprintprinters?view=graph-rest-1.0 Find more info here
    */
    public function post(PullPrintPrinter $body, ?PullPrintPrintersRequestBuilderPostRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toPostRequestInformation($body, $requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [PullPrintPrinter::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get a list of the pullPrintPrinter objects and their properties in the tenant.
     * @param PullPrintPrintersRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?PullPrintPrintersRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::GET;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            if ($requestConfiguration->queryParameters !== null) {
                $requestInfo->setQueryParameters($requestConfiguration->queryParameters);
            }
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        return $requestInfo;
    }

    /**
     * Create a new pullPrintPrinter object asynchronously.
     * @param PullPrintPrinter $body The request body
     * @param PullPrintPrintersRequestBuilderPostRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toPostRequestInformation(PullPrintPrinter $body, ?PullPrintPrintersRequestBuilderPostRequestConfiguration $requestConfiguration = null): RequestInformation {
        $requestInfo = new RequestInformation();
        $requestInfo->urlTemplate = $this->urlTemplate;
        $requestInfo->pathParameters = $this->pathParameters;
        $requestInfo->httpMethod = HttpMethod::POST;
        if ($requestConfiguration !== null) {
            $requestInfo->addHeaders($requestConfiguration->headers);
            $requestInfo->addRequestOptions(...$requestConfiguration->options);
        }
        $requestInfo->tryAddHeader('Accept', "application/json");
        $requestInfo->setContentFromParsable($this->requestAdapter, "application/json", $body);
        return $requestInfo;
    }

    /**
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return PullPrintPrintersRequestBuilder
    */
    public function withUrl(string $rawUrl): PullPrintPrintersRequestBuilder {
        return new PullPrintPrintersRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
