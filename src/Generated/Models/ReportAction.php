<?php

namespace Microsoft\Graph\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class ReportAction extends Enum {
    public const UNKNOWN = "unknown";
    public const JUNK = "junk";
    public const NOT_JUNK = "notJunk";
    public const PHISH = "phish";
    public const UNKNOWN_FUTURE_VALUE = "unknownFutureValue";
}
