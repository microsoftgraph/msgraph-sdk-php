<?php

namespace Microsoft\Graph\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PullPrintPrinter extends PrinterBase implements Parsable 
{
    /**
     * Instantiates a new PullPrintPrinter and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.pullPrintPrinter');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PullPrintPrinter
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PullPrintPrinter {
        return new PullPrintPrinter();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'includeAllPrinters' => fn(ParseNode $n) => $o->setIncludeAllPrinters($n->getBooleanValue()),
            'printers' => fn(ParseNode $n) => $o->setPrinters($n->getCollectionOfObjectValues([Printer::class, 'createFromDiscriminatorValue'])),
            'registeredDateTime' => fn(ParseNode $n) => $o->setRegisteredDateTime($n->getDateTimeValue()),
            'shares' => fn(ParseNode $n) => $o->setShares($n->getCollectionOfObjectValues([PrinterShare::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the includeAllPrinters property value. Indicates whether every printer in the tenant is automatically a member of this pull print printer. When true, the printers collection doesn't need to be managed explicitly.
     * @return bool|null
    */
    public function getIncludeAllPrinters(): ?bool {
        $val = $this->getBackingStore()->get('includeAllPrinters');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'includeAllPrinters'");
    }

    /**
     * Gets the printers property value. The member printers at which print jobs sent to this pull print printer can be released. Use Add printer and Remove printer to manage explicit membership.
     * @return array<Printer>|null
    */
    public function getPrinters(): ?array {
        $val = $this->getBackingStore()->get('printers');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, Printer::class);
            /** @var array<Printer>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'printers'");
    }

    /**
     * Gets the registeredDateTime property value. The date and time when the pull print printer was registered. Read-only. The timestamp type represents date and time information using ISO 8601 format and is always in UTC. For example, midnight UTC on Jan 1, 2024, is 2024-01-01T00:00:00Z.
     * @return DateTime|null
    */
    public function getRegisteredDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('registeredDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'registeredDateTime'");
    }

    /**
     * Gets the shares property value. The printer shares that are associated with this pull print printer.
     * @return array<PrinterShare>|null
    */
    public function getShares(): ?array {
        $val = $this->getBackingStore()->get('shares');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, PrinterShare::class);
            /** @var array<PrinterShare>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'shares'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeBooleanValue('includeAllPrinters', $this->getIncludeAllPrinters());
        $writer->writeCollectionOfObjectValues('printers', $this->getPrinters());
        $writer->writeDateTimeValue('registeredDateTime', $this->getRegisteredDateTime());
        $writer->writeCollectionOfObjectValues('shares', $this->getShares());
    }

    /**
     * Sets the includeAllPrinters property value. Indicates whether every printer in the tenant is automatically a member of this pull print printer. When true, the printers collection doesn't need to be managed explicitly.
     * @param bool|null $value Value to set for the includeAllPrinters property.
    */
    public function setIncludeAllPrinters(?bool $value): void {
        $this->getBackingStore()->set('includeAllPrinters', $value);
    }

    /**
     * Sets the printers property value. The member printers at which print jobs sent to this pull print printer can be released. Use Add printer and Remove printer to manage explicit membership.
     * @param array<Printer>|null $value Value to set for the printers property.
    */
    public function setPrinters(?array $value): void {
        $this->getBackingStore()->set('printers', $value);
    }

    /**
     * Sets the registeredDateTime property value. The date and time when the pull print printer was registered. Read-only. The timestamp type represents date and time information using ISO 8601 format and is always in UTC. For example, midnight UTC on Jan 1, 2024, is 2024-01-01T00:00:00Z.
     * @param DateTime|null $value Value to set for the registeredDateTime property.
    */
    public function setRegisteredDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('registeredDateTime', $value);
    }

    /**
     * Sets the shares property value. The printer shares that are associated with this pull print printer.
     * @param array<PrinterShare>|null $value Value to set for the shares property.
    */
    public function setShares(?array $value): void {
        $this->getBackingStore()->set('shares', $value);
    }

}
