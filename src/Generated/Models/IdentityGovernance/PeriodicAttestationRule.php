<?php

namespace Microsoft\Graph\Generated\Models\IdentityGovernance;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class PeriodicAttestationRule extends LifecyclePolicyRule implements Parsable 
{
    /**
     * Instantiates a new PeriodicAttestationRule and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.identityGovernance.periodicAttestationRule');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return PeriodicAttestationRule
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): PeriodicAttestationRule {
        return new PeriodicAttestationRule();
    }

    /**
     * Gets the attestationIntervalInDays property value. The number of days within which an identity must be attested to remain compliant with the rule.
     * @return int|null
    */
    public function getAttestationIntervalInDays(): ?int {
        $val = $this->getBackingStore()->get('attestationIntervalInDays');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'attestationIntervalInDays'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'attestationIntervalInDays' => fn(ParseNode $n) => $o->setAttestationIntervalInDays($n->getIntegerValue()),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeIntegerValue('attestationIntervalInDays', $this->getAttestationIntervalInDays());
    }

    /**
     * Sets the attestationIntervalInDays property value. The number of days within which an identity must be attested to remain compliant with the rule.
     * @param int|null $value Value to set for the attestationIntervalInDays property.
    */
    public function setAttestationIntervalInDays(?int $value): void {
        $this->getBackingStore()->set('attestationIntervalInDays', $value);
    }

}
