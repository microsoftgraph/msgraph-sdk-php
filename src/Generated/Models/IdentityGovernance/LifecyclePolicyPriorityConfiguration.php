<?php

namespace Microsoft\Graph\Generated\Models\IdentityGovernance;

use Microsoft\Graph\Generated\Models\Entity;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class LifecyclePolicyPriorityConfiguration extends Entity implements Parsable 
{
    /**
     * Instantiates a new LifecyclePolicyPriorityConfiguration and sets the default values.
    */
    public function __construct() {
        parent::__construct();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return LifecyclePolicyPriorityConfiguration
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): LifecyclePolicyPriorityConfiguration {
        return new LifecyclePolicyPriorityConfiguration();
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'orderedPolicyIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setOrderedPolicyIds($val);
            },
            'subjectType' => fn(ParseNode $n) => $o->setSubjectType($n->getEnumValue(SubjectType::class)),
        ]);
    }

    /**
     * Gets the orderedPolicyIds property value. The identifiers of the lifecycle policies in evaluation priority order. The first policy in the collection has the highest priority. A maximum of 10 policies are allowed per subject type.
     * @return array<string>|null
    */
    public function getOrderedPolicyIds(): ?array {
        $val = $this->getBackingStore()->get('orderedPolicyIds');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'orderedPolicyIds'");
    }

    /**
     * Gets the subjectType property value. The subjectType property
     * @return SubjectType|null
    */
    public function getSubjectType(): ?SubjectType {
        $val = $this->getBackingStore()->get('subjectType');
        if (is_null($val) || $val instanceof SubjectType) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'subjectType'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeCollectionOfPrimitiveValues('orderedPolicyIds', $this->getOrderedPolicyIds());
        $writer->writeEnumValue('subjectType', $this->getSubjectType());
    }

    /**
     * Sets the orderedPolicyIds property value. The identifiers of the lifecycle policies in evaluation priority order. The first policy in the collection has the highest priority. A maximum of 10 policies are allowed per subject type.
     * @param array<string>|null $value Value to set for the orderedPolicyIds property.
    */
    public function setOrderedPolicyIds(?array $value): void {
        $this->getBackingStore()->set('orderedPolicyIds', $value);
    }

    /**
     * Sets the subjectType property value. The subjectType property
     * @param SubjectType|null $value Value to set for the subjectType property.
    */
    public function setSubjectType(?SubjectType $value): void {
        $this->getBackingStore()->set('subjectType', $value);
    }

}
