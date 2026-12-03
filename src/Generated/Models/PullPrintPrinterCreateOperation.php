<?php

namespace Microsoft\Graph\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PullPrintPrinterCreateOperation extends PrintOperation implements Parsable 
{
    /**
     * Instantiates a new PullPrintPrinterCreateOperation and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.pullPrintPrinterCreateOperation');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PullPrintPrinterCreateOperation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PullPrintPrinterCreateOperation {
        return new PullPrintPrinterCreateOperation();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'pullPrintPrinter' => fn(ParseNode $n) => $o->setPullPrintPrinter($n->getObjectValue([PullPrintPrinter::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the pullPrintPrinter property value. The pull print printer that this operation creates.
     * @return PullPrintPrinter|null
    */
    public function getPullPrintPrinter(): ?PullPrintPrinter {
        $val = $this->getBackingStore()->get('pullPrintPrinter');
        if (is_null($val) || $val instanceof PullPrintPrinter) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'pullPrintPrinter'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeObjectValue('pullPrintPrinter', $this->getPullPrintPrinter());
    }

    /**
     * Sets the pullPrintPrinter property value. The pull print printer that this operation creates.
     * @param PullPrintPrinter|null $value Value to set for the pullPrintPrinter property.
    */
    public function setPullPrintPrinter(?PullPrintPrinter $value): void {
        $this->getBackingStore()->set('pullPrintPrinter', $value);
    }

}
