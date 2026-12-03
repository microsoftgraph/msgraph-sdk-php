<?php

namespace Microsoft\Graph\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class PrinterShare extends PrinterBase implements Parsable 
{
    /**
     * Instantiates a new PrinterShare and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.printerShare');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PrinterShare
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PrinterShare {
        return new PrinterShare();
    }

    /**
     * Gets the allowAllUsers property value. If true, all users and groups will be granted access to this printer share. This supersedes the allow lists defined by the allowedUsers and allowedGroups navigation properties.
     * @return bool|null
    */
    public function getAllowAllUsers(): ?bool {
        $val = $this->getBackingStore()->get('allowAllUsers');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'allowAllUsers'");
    }

    /**
     * Gets the allowedGroups property value. The groups whose users have access to print using the printer.
     * @return array<Group>|null
    */
    public function getAllowedGroups(): ?array {
        $val = $this->getBackingStore()->get('allowedGroups');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, Group::class);
            /** @var array<Group>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'allowedGroups'");
    }

    /**
     * Gets the allowedUsers property value. The users who have access to print using the printer.
     * @return array<User>|null
    */
    public function getAllowedUsers(): ?array {
        $val = $this->getBackingStore()->get('allowedUsers');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, User::class);
            /** @var array<User>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'allowedUsers'");
    }

    /**
     * Gets the createdDateTime property value. The DateTimeOffset when the printer share was created. Read-only.
     * @return DateTime|null
    */
    public function getCreatedDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('createdDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdDateTime'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'allowAllUsers' => fn(ParseNode $n) => $o->setAllowAllUsers($n->getBooleanValue()),
            'allowedGroups' => fn(ParseNode $n) => $o->setAllowedGroups($n->getCollectionOfObjectValues([Group::class, 'createFromDiscriminatorValue'])),
            'allowedUsers' => fn(ParseNode $n) => $o->setAllowedUsers($n->getCollectionOfObjectValues([User::class, 'createFromDiscriminatorValue'])),
            'createdDateTime' => fn(ParseNode $n) => $o->setCreatedDateTime($n->getDateTimeValue()),
            'holdJobsForSecureRelease' => fn(ParseNode $n) => $o->setHoldJobsForSecureRelease($n->getBooleanValue()),
            'printer' => fn(ParseNode $n) => $o->setPrinter($n->getObjectValue([Printer::class, 'createFromDiscriminatorValue'])),
            'pullPrintPrinter' => fn(ParseNode $n) => $o->setPullPrintPrinter($n->getObjectValue([PullPrintPrinter::class, 'createFromDiscriminatorValue'])),
            'viewPoint' => fn(ParseNode $n) => $o->setViewPoint($n->getObjectValue([PrinterShareViewpoint::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Gets the holdJobsForSecureRelease property value. Indicates whether print jobs that are sent to this printer share are held in the cloud until a user releases them at the printer.
     * @return bool|null
    */
    public function getHoldJobsForSecureRelease(): ?bool {
        $val = $this->getBackingStore()->get('holdJobsForSecureRelease');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'holdJobsForSecureRelease'");
    }

    /**
     * Gets the printer property value. The printer associated with this printer share.
     * @return Printer|null
    */
    public function getPrinter(): ?Printer {
        $val = $this->getBackingStore()->get('printer');
        if (is_null($val) || $val instanceof Printer) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'printer'");
    }

    /**
     * Gets the pullPrintPrinter property value. The pull print printer that is associated with this printer share.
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
     * Gets the viewPoint property value. Additional data for a printer share as viewed by the signed-in user.
     * @return PrinterShareViewpoint|null
    */
    public function getViewPoint(): ?PrinterShareViewpoint {
        $val = $this->getBackingStore()->get('viewPoint');
        if (is_null($val) || $val instanceof PrinterShareViewpoint) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'viewPoint'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeBooleanValue('allowAllUsers', $this->getAllowAllUsers());
        $writer->writeCollectionOfObjectValues('allowedGroups', $this->getAllowedGroups());
        $writer->writeCollectionOfObjectValues('allowedUsers', $this->getAllowedUsers());
        $writer->writeDateTimeValue('createdDateTime', $this->getCreatedDateTime());
        $writer->writeBooleanValue('holdJobsForSecureRelease', $this->getHoldJobsForSecureRelease());
        $writer->writeObjectValue('printer', $this->getPrinter());
        $writer->writeObjectValue('pullPrintPrinter', $this->getPullPrintPrinter());
        $writer->writeObjectValue('viewPoint', $this->getViewPoint());
    }

    /**
     * Sets the allowAllUsers property value. If true, all users and groups will be granted access to this printer share. This supersedes the allow lists defined by the allowedUsers and allowedGroups navigation properties.
     * @param bool|null $value Value to set for the allowAllUsers property.
    */
    public function setAllowAllUsers(?bool $value): void {
        $this->getBackingStore()->set('allowAllUsers', $value);
    }

    /**
     * Sets the allowedGroups property value. The groups whose users have access to print using the printer.
     * @param array<Group>|null $value Value to set for the allowedGroups property.
    */
    public function setAllowedGroups(?array $value): void {
        $this->getBackingStore()->set('allowedGroups', $value);
    }

    /**
     * Sets the allowedUsers property value. The users who have access to print using the printer.
     * @param array<User>|null $value Value to set for the allowedUsers property.
    */
    public function setAllowedUsers(?array $value): void {
        $this->getBackingStore()->set('allowedUsers', $value);
    }

    /**
     * Sets the createdDateTime property value. The DateTimeOffset when the printer share was created. Read-only.
     * @param DateTime|null $value Value to set for the createdDateTime property.
    */
    public function setCreatedDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('createdDateTime', $value);
    }

    /**
     * Sets the holdJobsForSecureRelease property value. Indicates whether print jobs that are sent to this printer share are held in the cloud until a user releases them at the printer.
     * @param bool|null $value Value to set for the holdJobsForSecureRelease property.
    */
    public function setHoldJobsForSecureRelease(?bool $value): void {
        $this->getBackingStore()->set('holdJobsForSecureRelease', $value);
    }

    /**
     * Sets the printer property value. The printer associated with this printer share.
     * @param Printer|null $value Value to set for the printer property.
    */
    public function setPrinter(?Printer $value): void {
        $this->getBackingStore()->set('printer', $value);
    }

    /**
     * Sets the pullPrintPrinter property value. The pull print printer that is associated with this printer share.
     * @param PullPrintPrinter|null $value Value to set for the pullPrintPrinter property.
    */
    public function setPullPrintPrinter(?PullPrintPrinter $value): void {
        $this->getBackingStore()->set('pullPrintPrinter', $value);
    }

    /**
     * Sets the viewPoint property value. Additional data for a printer share as viewed by the signed-in user.
     * @param PrinterShareViewpoint|null $value Value to set for the viewPoint property.
    */
    public function setViewPoint(?PrinterShareViewpoint $value): void {
        $this->getBackingStore()->set('viewPoint', $value);
    }

}
