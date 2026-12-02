<?php

namespace Microsoft\Graph\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

class PrinterProvidedReleaseSupport implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new PrinterProvidedReleaseSupport and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrinterProvidedReleaseSupport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrinterProvidedReleaseSupport {
        return new PrinterProvidedReleaseSupport();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'isPullPrintEnabled' => fn(ParseNode $n) => $o->setIsPullPrintEnabled($n->getBooleanValue()),
            'jobReleaseMethods' => fn(ParseNode $n) => $o->setJobReleaseMethods($n->getEnumValue(PrintJobReleaseMethods::class)),
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
        ];
    }

    /**
     * Gets the isPullPrintEnabled property value. Indicates whether the physical printer supports pull printing using printer-provided job release methods.
     * @return bool|null
    */
    public function getIsPullPrintEnabled(): ?bool {
        $val = $this->getBackingStore()->get('isPullPrintEnabled');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'isPullPrintEnabled'");
    }

    /**
     * Gets the jobReleaseMethods property value. The jobReleaseMethods property
     * @return PrintJobReleaseMethods|null
    */
    public function getJobReleaseMethods(): ?PrintJobReleaseMethods {
        $val = $this->getBackingStore()->get('jobReleaseMethods');
        if (is_null($val) || $val instanceof PrintJobReleaseMethods) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'jobReleaseMethods'");
    }

    /**
     * Gets the @odata.type property value. The OdataType property
     * @return string|null
    */
    public function getOdataType(): ?string {
        $val = $this->getBackingStore()->get('odataType');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'odataType'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('isPullPrintEnabled', $this->getIsPullPrintEnabled());
        $writer->writeEnumValue('jobReleaseMethods', $this->getJobReleaseMethods());
        $writer->writeStringValue('@odata.type', $this->getOdataType());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the isPullPrintEnabled property value. Indicates whether the physical printer supports pull printing using printer-provided job release methods.
     * @param bool|null $value Value to set for the isPullPrintEnabled property.
    */
    public function setIsPullPrintEnabled(?bool $value): void {
        $this->getBackingStore()->set('isPullPrintEnabled', $value);
    }

    /**
     * Sets the jobReleaseMethods property value. The jobReleaseMethods property
     * @param PrintJobReleaseMethods|null $value Value to set for the jobReleaseMethods property.
    */
    public function setJobReleaseMethods(?PrintJobReleaseMethods $value): void {
        $this->getBackingStore()->set('jobReleaseMethods', $value);
    }

    /**
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

}
