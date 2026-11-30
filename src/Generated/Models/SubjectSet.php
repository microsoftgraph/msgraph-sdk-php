<?php

namespace Microsoft\Graph\Generated\Models;

use Microsoft\Graph\Generated\Models\IdentityGovernance\AllExcludingAgentBuilderPlatformsSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\AllExcludingGroupsSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\AllExcludingSpecificObjectsSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\GroupBasedSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\RuleBasedSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\SelectedAgentBuilderPlatformsSubjectSet;
use Microsoft\Graph\Generated\Models\IdentityGovernance\SelectedObjectsSubjectSet;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

class SubjectSet implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SubjectSet and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SubjectSet
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SubjectSet {
        $mappingValueNode = $parseNode->getChildNode("@odata.type");
        if ($mappingValueNode !== null) {
            $mappingValue = $mappingValueNode->getStringValue();
            switch ($mappingValue) {
                case '#microsoft.graph.attributeRuleMembers': return new AttributeRuleMembers();
                case '#microsoft.graph.connectedOrganizationMembers': return new ConnectedOrganizationMembers();
                case '#microsoft.graph.externalSponsors': return new ExternalSponsors();
                case '#microsoft.graph.groupMembers': return new GroupMembers();
                case '#microsoft.graph.identityGovernance.allExcludingAgentBuilderPlatformsSubjectSet': return new AllExcludingAgentBuilderPlatformsSubjectSet();
                case '#microsoft.graph.identityGovernance.allExcludingGroupsSubjectSet': return new AllExcludingGroupsSubjectSet();
                case '#microsoft.graph.identityGovernance.allExcludingSpecificObjectsSubjectSet': return new AllExcludingSpecificObjectsSubjectSet();
                case '#microsoft.graph.identityGovernance.groupBasedSubjectSet': return new GroupBasedSubjectSet();
                case '#microsoft.graph.identityGovernance.ruleBasedSubjectSet': return new RuleBasedSubjectSet();
                case '#microsoft.graph.identityGovernance.selectedAgentBuilderPlatformsSubjectSet': return new SelectedAgentBuilderPlatformsSubjectSet();
                case '#microsoft.graph.identityGovernance.selectedObjectsSubjectSet': return new SelectedObjectsSubjectSet();
                case '#microsoft.graph.internalSponsors': return new InternalSponsors();
                case '#microsoft.graph.requestorManager': return new RequestorManager();
                case '#microsoft.graph.singleServicePrincipal': return new SingleServicePrincipal();
                case '#microsoft.graph.singleUser': return new SingleUser();
                case '#microsoft.graph.targetAgentIdentitySponsorsOrOwners': return new TargetAgentIdentitySponsorsOrOwners();
                case '#microsoft.graph.targetApplicationOwners': return new TargetApplicationOwners();
                case '#microsoft.graph.targetManager': return new TargetManager();
                case '#microsoft.graph.targetUserSponsors': return new TargetUserSponsors();
            }
        }
        return new SubjectSet();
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
            '@odata.type' => fn(ParseNode $n) => $o->setOdataType($n->getStringValue()),
        ];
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
     * Sets the @odata.type property value. The OdataType property
     * @param string|null $value Value to set for the @odata.type property.
    */
    public function setOdataType(?string $value): void {
        $this->getBackingStore()->set('odataType', $value);
    }

}
