<?php

namespace Microsoft\Graph\Generated\EscapedPrint\PullPrintPrinters\Item\Jobs\ReleaseWait;

use Exception;
use Http\Promise\Promise;
use Microsoft\Graph\Generated\Models\ODataErrors\ODataError;
use Microsoft\Kiota\Abstractions\BaseRequestBuilder;
use Microsoft\Kiota\Abstractions\HttpMethod;
use Microsoft\Kiota\Abstractions\RequestAdapter;
use Microsoft\Kiota\Abstractions\RequestInformation;

/**
 * Provides operations to call the releaseWait method.
*/
class ReleaseWaitRequestBuilder extends BaseRequestBuilder 
{
    /**
     * Instantiates a new ReleaseWaitRequestBuilder and sets the default values.
     * @param array<string, mixed>|string $pathParametersOrRawUrl Path parameters for the request or a String representing the raw URL.
     * @param RequestAdapter $requestAdapter The request adapter to use to execute the requests.
    */
    public function __construct($pathParametersOrRawUrl, RequestAdapter $requestAdapter) {
        parent::__construct($requestAdapter, [], '{+baseurl}/print/pullPrintPrinters/{pullPrintPrinter%2Did}/jobs/releaseWait(){?%24count,%24expand,%24filter,%24orderby,%24search,%24select,%24skip,%24top}');
        if (is_array($pathParametersOrRawUrl)) {
            $this->pathParameters = $pathParametersOrRawUrl;
        } else {
            $this->pathParameters = ['request-raw-url' => $pathParametersOrRawUrl];
        }
    }

    /**
     * Get the signed-in user's printJob objects that are held in the cloud for secure release and can be released at the specified physical printer. The results include eligible jobs submitted to pullPrintPrinter resources that the specified physical printer is a member of.
     * @param ReleaseWaitRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return Promise<ReleaseWaitGetResponse|null>
     * @throws Exception
     * @link https://learn.microsoft.com/graph/api/printjob-releasewait?view=graph-rest-1.0 Find more info here
    */
    public function get(?ReleaseWaitRequestBuilderGetRequestConfiguration $requestConfiguration = null): Promise {
        $requestInfo = $this->toGetRequestInformation($requestConfiguration);
        $errorMappings = [
                'XXX' => [ODataError::class, 'createFromDiscriminatorValue'],
        ];
        return $this->requestAdapter->sendAsync($requestInfo, [ReleaseWaitGetResponse::class, 'createFromDiscriminatorValue'], $errorMappings);
    }

    /**
     * Get the signed-in user's printJob objects that are held in the cloud for secure release and can be released at the specified physical printer. The results include eligible jobs submitted to pullPrintPrinter resources that the specified physical printer is a member of.
     * @param ReleaseWaitRequestBuilderGetRequestConfiguration|null $requestConfiguration Configuration for the request such as headers, query parameters, and middleware options.
     * @return RequestInformation
    */
    public function toGetRequestInformation(?ReleaseWaitRequestBuilderGetRequestConfiguration $requestConfiguration = null): RequestInformation {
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
     * Returns a request builder with the provided arbitrary URL. Using this method means any other path or query parameters are ignored.
     * @param string $rawUrl The raw URL to use for the request builder.
     * @return ReleaseWaitRequestBuilder
    */
    public function withUrl(string $rawUrl): ReleaseWaitRequestBuilder {
        return new ReleaseWaitRequestBuilder($rawUrl, $this->requestAdapter);
    }

}
