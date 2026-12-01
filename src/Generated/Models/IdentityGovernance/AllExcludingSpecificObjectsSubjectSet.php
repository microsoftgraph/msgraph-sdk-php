<?php

namespace Microsoft\Graph\Generated\Models\IdentityGovernance;

use Microsoft\Graph\Generated\Models\DirectoryObject;
use Microsoft\Graph\Generated\Models\SubjectSet;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class AllExcludingSpecificObjectsSubjectSet extends SubjectSet implements Parsable 
{
    /**
     * Instantiates a new AllExcludingSpecificObjectsSubjectSet and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.identityGovernance.allExcludingSpecificObjectsSubjectSet');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AllExcludingSpecificObjectsSubjectSet
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AllExcludingSpecificObjectsSubjectSet {
        return new AllExcludingSpecificObjectsSubjectSet();
    }

    /**
     * Gets the excludedObjects property value. The excludedObjects property
     * @return array<DirectoryObject>|null
    */
    public function getExcludedObjects(): ?array {
        $val = $this->getBackingStore()->get('excludedObjects');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, DirectoryObject::class);
            /** @var array<DirectoryObject>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'excludedObjects'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'excludedObjects' => fn(ParseNode $n) => $o->setExcludedObjects($n->getCollectionOfObjectValues([DirectoryObject::class, 'createFromDiscriminatorValue'])),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfObjectValues('excludedObjects', $this->getExcludedObjects());
    }

    /**
     * Sets the excludedObjects property value. The excludedObjects property
     * @param array<DirectoryObject>|null $value Value to set for the excludedObjects property.
    */
    public function setExcludedObjects(?array $value): void {
        $this->getBackingStore()->set('excludedObjects', $value);
    }

}
