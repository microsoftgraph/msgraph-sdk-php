<?php

namespace Microsoft\Graph\Generated\Models\IdentityGovernance;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;

class DisableThenDeleteEnforcementAction extends LifecyclePolicyEnforcementAction implements Parsable 
{
    /**
     * Instantiates a new DisableThenDeleteEnforcementAction and sets the default values.
    */
    public function __construct() {
        parent::__construct();
        $this->setOdataType('#microsoft.graph.identityGovernance.disableThenDeleteEnforcementAction');
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return DisableThenDeleteEnforcementAction
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): DisableThenDeleteEnforcementAction {
        return new DisableThenDeleteEnforcementAction();
    }

    /**
     * Gets the deletionGracePeriodInDays property value. The number of days to wait after disabling a non-compliant identity before deleting it.
     * @return int|null
    */
    public function getDeletionGracePeriodInDays(): ?int {
        $val = $this->getBackingStore()->get('deletionGracePeriodInDays');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'deletionGracePeriodInDays'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return array_merge(parent::getFieldDeserializers(), [
            'deletionGracePeriodInDays' => fn(ParseNode $n) => $o->setDeletionGracePeriodInDays($n->getIntegerValue()),
        ]);
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        parent::serialize($writer);
        $writer->writeIntegerValue('deletionGracePeriodInDays', $this->getDeletionGracePeriodInDays());
    }

    /**
     * Sets the deletionGracePeriodInDays property value. The number of days to wait after disabling a non-compliant identity before deleting it.
     * @param int|null $value Value to set for the deletionGracePeriodInDays property.
    */
    public function setDeletionGracePeriodInDays(?int $value): void {
        $this->getBackingStore()->set('deletionGracePeriodInDays', $value);
    }

}
