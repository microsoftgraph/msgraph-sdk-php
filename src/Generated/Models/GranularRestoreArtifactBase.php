<?php

namespace Microsoft\Graph\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class GranularRestoreArtifactBase extends Entity implements Parsable 
{
    /**
     * Instantiates a new GranularRestoreArtifactBase and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return GranularRestoreArtifactBase
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): GranularRestoreArtifactBase {
        $mappingValueNode = $parseNode->getChildNode("@odata.type");
        if ($mappingValueNode !== null) {
            $mappingValue = $mappingValueNode->getStringValue();
            switch ($mappingValue) {
                case '#microsoft.graph.granularDriveRestoreArtifact': return new GranularDriveRestoreArtifact();
                case '#microsoft.graph.granularSiteRestoreArtifact': return new GranularSiteRestoreArtifact();
            }
        }
        return new GranularRestoreArtifactBase();
    }

    /**
     * Gets the browseSessionId property value. The unique identifier of the browseSession
     * @return string|null
    */
    public function getBrowseSessionId(): ?string {
        $val = $this->getBackingStore()->get('browseSessionId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'browseSessionId'");
    }

    /**
     * Gets the completionDateTime property value. Date time when the artifact's restoration completes.
     * @return DateTime|null
    */
    public function getCompletionDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('completionDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'completionDateTime'");
    }

    /**
     * Gets the destinationType property value. The restoration destination. The possible values are: new, inPlace, unknownFutureValue. Nullable. Use inPlace to restore to the original location.
     * @return DestinationType|null
    */
    public function getDestinationType(): ?DestinationType {
        $val = $this->getBackingStore()->get('destinationType');
        if (is_null($val) || $val instanceof DestinationType) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'destinationType'");
    }

    /**
     * Gets the error property value. Contains error details if the restoration fails or completes with an error.
     * @return PublicError|null
    */
    public function getError(): ?PublicError {
        $val = $this->getBackingStore()->get('error');
        if (is_null($val) || $val instanceof PublicError) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'error'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'browseSessionId' => fn(ParseNode $n) => $o->setBrowseSessionId($n->getStringValue()),
            'completionDateTime' => fn(ParseNode $n) => $o->setCompletionDateTime($n->getDateTimeValue()),
            'destinationType' => fn(ParseNode $n) => $o->setDestinationType($n->getEnumValue(DestinationType::class)),
            'error' => fn(ParseNode $n) => $o->setError($n->getObjectValue([PublicError::class, 'createFromDiscriminatorValue'])),
            'restoredItemKey' => fn(ParseNode $n) => $o->setRestoredItemKey($n->getStringValue()),
            'restoredItemPath' => fn(ParseNode $n) => $o->setRestoredItemPath($n->getStringValue()),
            'restoredItemWebUrl' => fn(ParseNode $n) => $o->setRestoredItemWebUrl($n->getStringValue()),
            'restorePointDateTime' => fn(ParseNode $n) => $o->setRestorePointDateTime($n->getDateTimeValue()),
            'startDateTime' => fn(ParseNode $n) => $o->setStartDateTime($n->getDateTimeValue()),
            'status' => fn(ParseNode $n) => $o->setStatus($n->getEnumValue(ArtifactRestoreStatus::class)),
            'webUrl' => fn(ParseNode $n) => $o->setWebUrl($n->getStringValue()),
        ]);
    }

    /**
     * Gets the restoredItemKey property value. The unique identifier for the restored artifact.
     * @return string|null
    */
    public function getRestoredItemKey(): ?string {
        $val = $this->getBackingStore()->get('restoredItemKey');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'restoredItemKey'");
    }

    /**
     * Gets the restoredItemPath property value. The path of the restored artifact. It's the path of the folder where all the artifacts are restored within a granular restore session.
     * @return string|null
    */
    public function getRestoredItemPath(): ?string {
        $val = $this->getBackingStore()->get('restoredItemPath');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'restoredItemPath'");
    }

    /**
     * Gets the restoredItemWebUrl property value. The web url of the restored artifact.
     * @return string|null
    */
    public function getRestoredItemWebUrl(): ?string {
        $val = $this->getBackingStore()->get('restoredItemWebUrl');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'restoredItemWebUrl'");
    }

    /**
     * Gets the restorePointDateTime property value. The restore point date time to which the artifact is restored.
     * @return DateTime|null
    */
    public function getRestorePointDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('restorePointDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'restorePointDateTime'");
    }

    /**
     * Gets the startDateTime property value. The start time of the restoration.
     * @return DateTime|null
    */
    public function getStartDateTime(): ?DateTime {
        $val = $this->getBackingStore()->get('startDateTime');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'startDateTime'");
    }

    /**
     * Gets the status property value. The status property
     * @return ArtifactRestoreStatus|null
    */
    public function getStatus(): ?ArtifactRestoreStatus {
        $val = $this->getBackingStore()->get('status');
        if (is_null($val) || $val instanceof ArtifactRestoreStatus) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'status'");
    }

    /**
     * Gets the webUrl property value. The original web url of the artifact being restored.
     * @return string|null
    */
    public function getWebUrl(): ?string {
        $val = $this->getBackingStore()->get('webUrl');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'webUrl'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeStringValue('browseSessionId', $this->getBrowseSessionId());
        $writer->writeDateTimeValue('completionDateTime', $this->getCompletionDateTime());
        $writer->writeEnumValue('destinationType', $this->getDestinationType());
        $writer->writeObjectValue('error', $this->getError());
        $writer->writeStringValue('restoredItemKey', $this->getRestoredItemKey());
        $writer->writeStringValue('restoredItemPath', $this->getRestoredItemPath());
        $writer->writeStringValue('restoredItemWebUrl', $this->getRestoredItemWebUrl());
        $writer->writeDateTimeValue('restorePointDateTime', $this->getRestorePointDateTime());
        $writer->writeDateTimeValue('startDateTime', $this->getStartDateTime());
        $writer->writeEnumValue('status', $this->getStatus());
        $writer->writeStringValue('webUrl', $this->getWebUrl());
    }

    /**
     * Sets the browseSessionId property value. The unique identifier of the browseSession
     * @param string|null $value Value to set for the browseSessionId property.
    */
    public function setBrowseSessionId(?string $value): void {
        $this->getBackingStore()->set('browseSessionId', $value);
    }

    /**
     * Sets the completionDateTime property value. Date time when the artifact's restoration completes.
     * @param DateTime|null $value Value to set for the completionDateTime property.
    */
    public function setCompletionDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('completionDateTime', $value);
    }

    /**
     * Sets the destinationType property value. The restoration destination. The possible values are: new, inPlace, unknownFutureValue. Nullable. Use inPlace to restore to the original location.
     * @param DestinationType|null $value Value to set for the destinationType property.
    */
    public function setDestinationType(?DestinationType $value): void {
        $this->getBackingStore()->set('destinationType', $value);
    }

    /**
     * Sets the error property value. Contains error details if the restoration fails or completes with an error.
     * @param PublicError|null $value Value to set for the error property.
    */
    public function setError(?PublicError $value): void {
        $this->getBackingStore()->set('error', $value);
    }

    /**
     * Sets the restoredItemKey property value. The unique identifier for the restored artifact.
     * @param string|null $value Value to set for the restoredItemKey property.
    */
    public function setRestoredItemKey(?string $value): void {
        $this->getBackingStore()->set('restoredItemKey', $value);
    }

    /**
     * Sets the restoredItemPath property value. The path of the restored artifact. It's the path of the folder where all the artifacts are restored within a granular restore session.
     * @param string|null $value Value to set for the restoredItemPath property.
    */
    public function setRestoredItemPath(?string $value): void {
        $this->getBackingStore()->set('restoredItemPath', $value);
    }

    /**
     * Sets the restoredItemWebUrl property value. The web url of the restored artifact.
     * @param string|null $value Value to set for the restoredItemWebUrl property.
    */
    public function setRestoredItemWebUrl(?string $value): void {
        $this->getBackingStore()->set('restoredItemWebUrl', $value);
    }

    /**
     * Sets the restorePointDateTime property value. The restore point date time to which the artifact is restored.
     * @param DateTime|null $value Value to set for the restorePointDateTime property.
    */
    public function setRestorePointDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('restorePointDateTime', $value);
    }

    /**
     * Sets the startDateTime property value. The start time of the restoration.
     * @param DateTime|null $value Value to set for the startDateTime property.
    */
    public function setStartDateTime(?DateTime $value): void {
        $this->getBackingStore()->set('startDateTime', $value);
    }

    /**
     * Sets the status property value. The status property
     * @param ArtifactRestoreStatus|null $value Value to set for the status property.
    */
    public function setStatus(?ArtifactRestoreStatus $value): void {
        $this->getBackingStore()->set('status', $value);
    }

    /**
     * Sets the webUrl property value. The original web url of the artifact being restored.
     * @param string|null $value Value to set for the webUrl property.
    */
    public function setWebUrl(?string $value): void {
        $this->getBackingStore()->set('webUrl', $value);
    }

}
