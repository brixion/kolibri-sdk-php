<?php

declare(strict_types=1);

/**
 * DocumentSession - Brixion Kolibri PHP SDK.
 * API document version: 4.1.1245.0
 */

namespace Brixion\Kolibri\Model;

use ArrayAccess;
use Brixion\Kolibri\ObjectSerializer;

/**
 * DocumentSession.
 * @implements \ArrayAccess<string, mixed>
 */
class DocumentSession implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
      * The original name of the model.
      *
      * @var string
      */
    protected static $modelTypeName = 'DocumentSession';

    /**
      * Array of property to type mappings. Used for (de)serialization
      *
      * @var string[]
      */
    protected static $attributeTypes = [
        'applicants_signing_info' => '\Brixion\Kolibri\Model\SigningInfo',
        'form_element_values' => '\Brixion\Kolibri\Model\FormElement[]',
        'linked_applicants' => '\Brixion\Kolibri\Model\LinkedRelation[]',
        'linked_assignment' => '\Brixion\Kolibri\Model\LinkedAssignment',
        'linked_document_template' => '\Brixion\Kolibri\Model\LinkedDocumentTemplate',
        'linked_notary' => '\Brixion\Kolibri\Model\LinkedRelation',
        'linked_property_managers' => '\Brixion\Kolibri\Model\LinkedRelation[]',
        'linked_vendors' => '\Brixion\Kolibri\Model\LinkedRelation[]',
        'list_of_goods' => '\Brixion\Kolibri\Model\ListOfGoodsValue',
        'md5_hash_generated_document' => 'string',
        'name' => 'string',
        'number_of_signings' => 'int',
        'url' => 'string',
        'vendors_signing_info' => '\Brixion\Kolibri\Model\SigningInfo',
        'blob_details' => '\Brixion\Kolibri\Model\DocumentSessionBlob',
        'date_time_created' => '\DateTime',
        'date_time_modified' => '\DateTime',
        'is_active' => 'bool',
        'is_new' => 'bool',
        'linked_created_by' => '\Brixion\Kolibri\Model\LinkedEmployee',
        'linked_modified_by' => '\Brixion\Kolibri\Model\LinkedEmployee',
        'real_estate_agency_id' => 'string',
        'id' => 'string',
    ];

    /**
      * Array of property to format mappings. Used for (de)serialization
      *
      * @var string[]
      * @phpstan-var array<string, string|null>
      * @psalm-var array<string, string|null>
      */
    protected static $attributeFormats = [
        'applicants_signing_info' => null,
        'form_element_values' => null,
        'linked_applicants' => null,
        'linked_assignment' => null,
        'linked_document_template' => null,
        'linked_notary' => null,
        'linked_property_managers' => null,
        'linked_vendors' => null,
        'list_of_goods' => null,
        'md5_hash_generated_document' => null,
        'name' => null,
        'number_of_signings' => 'int32',
        'url' => null,
        'vendors_signing_info' => null,
        'blob_details' => null,
        'date_time_created' => 'date-time',
        'date_time_modified' => 'date-time',
        'is_active' => null,
        'is_new' => null,
        'linked_created_by' => null,
        'linked_modified_by' => null,
        'real_estate_agency_id' => 'guid',
        'id' => 'guid',
    ];

    /**
      * Array of nullable properties. Used for (de)serialization
      *
      * @var boolean[]
      */
    protected static array $nullables = [
        'applicants_signing_info' => false,
        'form_element_values' => false,
        'linked_applicants' => false,
        'linked_assignment' => false,
        'linked_document_template' => false,
        'linked_notary' => false,
        'linked_property_managers' => false,
        'linked_vendors' => false,
        'list_of_goods' => false,
        'md5_hash_generated_document' => false,
        'name' => false,
        'number_of_signings' => false,
        'url' => false,
        'vendors_signing_info' => false,
        'blob_details' => false,
        'date_time_created' => false,
        'date_time_modified' => false,
        'is_active' => false,
        'is_new' => false,
        'linked_created_by' => false,
        'linked_modified_by' => false,
        'real_estate_agency_id' => false,
        'id' => false,
    ];

    /**
      * If a nullable field gets set to null, insert it here
      *
      * @var boolean[]
      */
    protected array $nullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function attributeTypes()
    {
        return self::$attributeTypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function attributeFormats()
    {
        return self::$attributeFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function nullables(): array
    {
        return self::$nullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getNullablesSetToNull(): array
    {
        return $this->nullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $nullablesSetToNull
     */
    private function setNullablesSetToNull(array $nullablesSetToNull): void
    {
        $this->nullablesSetToNull = $nullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::nullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getNullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'applicants_signing_info' => 'applicantsSigningInfo',
        'form_element_values' => 'formElementValues',
        'linked_applicants' => 'linkedApplicants',
        'linked_assignment' => 'linkedAssignment',
        'linked_document_template' => 'linkedDocumentTemplate',
        'linked_notary' => 'linkedNotary',
        'linked_property_managers' => 'linkedPropertyManagers',
        'linked_vendors' => 'linkedVendors',
        'list_of_goods' => 'listOfGoods',
        'md5_hash_generated_document' => 'md5HashGeneratedDocument',
        'name' => 'name',
        'number_of_signings' => 'numberOfSignings',
        'url' => 'url',
        'vendors_signing_info' => 'vendorsSigningInfo',
        'blob_details' => 'blobDetails',
        'date_time_created' => 'dateTimeCreated',
        'date_time_modified' => 'dateTimeModified',
        'is_active' => 'isActive',
        'is_new' => 'isNew',
        'linked_created_by' => 'linkedCreatedBy',
        'linked_modified_by' => 'linkedModifiedBy',
        'real_estate_agency_id' => 'realEstateAgencyId',
        'id' => 'id',
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'applicants_signing_info' => 'setApplicantsSigningInfo',
        'form_element_values' => 'setFormElementValues',
        'linked_applicants' => 'setLinkedApplicants',
        'linked_assignment' => 'setLinkedAssignment',
        'linked_document_template' => 'setLinkedDocumentTemplate',
        'linked_notary' => 'setLinkedNotary',
        'linked_property_managers' => 'setLinkedPropertyManagers',
        'linked_vendors' => 'setLinkedVendors',
        'list_of_goods' => 'setListOfGoods',
        'md5_hash_generated_document' => 'setMd5HashGeneratedDocument',
        'name' => 'setName',
        'number_of_signings' => 'setNumberOfSignings',
        'url' => 'setUrl',
        'vendors_signing_info' => 'setVendorsSigningInfo',
        'blob_details' => 'setBlobDetails',
        'date_time_created' => 'setDateTimeCreated',
        'date_time_modified' => 'setDateTimeModified',
        'is_active' => 'setIsActive',
        'is_new' => 'setIsNew',
        'linked_created_by' => 'setLinkedCreatedBy',
        'linked_modified_by' => 'setLinkedModifiedBy',
        'real_estate_agency_id' => 'setRealEstateAgencyId',
        'id' => 'setId',
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'applicants_signing_info' => 'getApplicantsSigningInfo',
        'form_element_values' => 'getFormElementValues',
        'linked_applicants' => 'getLinkedApplicants',
        'linked_assignment' => 'getLinkedAssignment',
        'linked_document_template' => 'getLinkedDocumentTemplate',
        'linked_notary' => 'getLinkedNotary',
        'linked_property_managers' => 'getLinkedPropertyManagers',
        'linked_vendors' => 'getLinkedVendors',
        'list_of_goods' => 'getListOfGoods',
        'md5_hash_generated_document' => 'getMd5HashGeneratedDocument',
        'name' => 'getName',
        'number_of_signings' => 'getNumberOfSignings',
        'url' => 'getUrl',
        'vendors_signing_info' => 'getVendorsSigningInfo',
        'blob_details' => 'getBlobDetails',
        'date_time_created' => 'getDateTimeCreated',
        'date_time_modified' => 'getDateTimeModified',
        'is_active' => 'getIsActive',
        'is_new' => 'getIsNew',
        'linked_created_by' => 'getLinkedCreatedBy',
        'linked_modified_by' => 'getLinkedModifiedBy',
        'real_estate_agency_id' => 'getRealEstateAgencyId',
        'id' => 'getId',
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$modelTypeName;
    }


    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('applicants_signing_info', $data ?? [], null);
        $this->setIfExists('form_element_values', $data ?? [], null);
        $this->setIfExists('linked_applicants', $data ?? [], null);
        $this->setIfExists('linked_assignment', $data ?? [], null);
        $this->setIfExists('linked_document_template', $data ?? [], null);
        $this->setIfExists('linked_notary', $data ?? [], null);
        $this->setIfExists('linked_property_managers', $data ?? [], null);
        $this->setIfExists('linked_vendors', $data ?? [], null);
        $this->setIfExists('list_of_goods', $data ?? [], null);
        $this->setIfExists('md5_hash_generated_document', $data ?? [], null);
        $this->setIfExists('name', $data ?? [], null);
        $this->setIfExists('number_of_signings', $data ?? [], null);
        $this->setIfExists('url', $data ?? [], null);
        $this->setIfExists('vendors_signing_info', $data ?? [], null);
        $this->setIfExists('blob_details', $data ?? [], null);
        $this->setIfExists('date_time_created', $data ?? [], null);
        $this->setIfExists('date_time_modified', $data ?? [], null);
        $this->setIfExists('is_active', $data ?? [], null);
        $this->setIfExists('is_new', $data ?? [], null);
        $this->setIfExists('linked_created_by', $data ?? [], null);
        $this->setIfExists('linked_modified_by', $data ?? [], null);
        $this->setIfExists('real_estate_agency_id', $data ?? [], null);
        $this->setIfExists('id', $data ?? [], null);
    }

    /**
    * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
    * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
    * $this->nullablesSetToNull array
    *
    * @param string $variableName
    * @param array  $fields
    * @param mixed  $defaultValue
    */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->nullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        if ($this->container['date_time_created'] === null) {
            $invalidProperties[] = "'date_time_created' can't be null";
        }
        if ($this->container['date_time_modified'] === null) {
            $invalidProperties[] = "'date_time_modified' can't be null";
        }
        if ($this->container['is_active'] === null) {
            $invalidProperties[] = "'is_active' can't be null";
        }
        if ($this->container['is_new'] === null) {
            $invalidProperties[] = "'is_new' can't be null";
        }
        if ($this->container['real_estate_agency_id'] === null) {
            $invalidProperties[] = "'real_estate_agency_id' can't be null";
        }
        if ($this->container['id'] === null) {
            $invalidProperties[] = "'id' can't be null";
        }
        if ((mb_strlen($this->container['id']) < 1)) {
            $invalidProperties[] = "invalid value for 'id', the character length must be bigger than or equal to 1.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets applicants_signing_info
     *
     * @return \Brixion\Kolibri\Model\SigningInfo|null
     */
    public function getApplicantsSigningInfo()
    {
        return $this->container['applicants_signing_info'];
    }

    /**
     * Sets applicants_signing_info
     *
     * @param \Brixion\Kolibri\Model\SigningInfo|null $applicants_signing_info applicants_signing_info
     *
     * @return self
     */
    public function setApplicantsSigningInfo($applicants_signing_info)
    {
        if (is_null($applicants_signing_info)) {
            throw new \InvalidArgumentException('non-nullable applicants_signing_info cannot be null');
        }
        $this->container['applicants_signing_info'] = $applicants_signing_info;

        return $this;
    }

    /**
     * Gets form_element_values
     *
     * @return \Brixion\Kolibri\Model\FormElement[]|null
     */
    public function getFormElementValues()
    {
        return $this->container['form_element_values'];
    }

    /**
     * Sets form_element_values
     *
     * @param \Brixion\Kolibri\Model\FormElement[]|null $form_element_values form_element_values
     *
     * @return self
     */
    public function setFormElementValues($form_element_values)
    {
        if (is_null($form_element_values)) {
            throw new \InvalidArgumentException('non-nullable form_element_values cannot be null');
        }
        $this->container['form_element_values'] = $form_element_values;

        return $this;
    }

    /**
     * Gets linked_applicants
     *
     * @return \Brixion\Kolibri\Model\LinkedRelation[]|null
     */
    public function getLinkedApplicants()
    {
        return $this->container['linked_applicants'];
    }

    /**
     * Sets linked_applicants
     *
     * @param \Brixion\Kolibri\Model\LinkedRelation[]|null $linked_applicants linked_applicants
     *
     * @return self
     */
    public function setLinkedApplicants($linked_applicants)
    {
        if (is_null($linked_applicants)) {
            throw new \InvalidArgumentException('non-nullable linked_applicants cannot be null');
        }
        $this->container['linked_applicants'] = $linked_applicants;

        return $this;
    }

    /**
     * Gets linked_assignment
     *
     * @return \Brixion\Kolibri\Model\LinkedAssignment|null
     */
    public function getLinkedAssignment()
    {
        return $this->container['linked_assignment'];
    }

    /**
     * Sets linked_assignment
     *
     * @param \Brixion\Kolibri\Model\LinkedAssignment|null $linked_assignment linked_assignment
     *
     * @return self
     */
    public function setLinkedAssignment($linked_assignment)
    {
        if (is_null($linked_assignment)) {
            throw new \InvalidArgumentException('non-nullable linked_assignment cannot be null');
        }
        $this->container['linked_assignment'] = $linked_assignment;

        return $this;
    }

    /**
     * Gets linked_document_template
     *
     * @return \Brixion\Kolibri\Model\LinkedDocumentTemplate|null
     */
    public function getLinkedDocumentTemplate()
    {
        return $this->container['linked_document_template'];
    }

    /**
     * Sets linked_document_template
     *
     * @param \Brixion\Kolibri\Model\LinkedDocumentTemplate|null $linked_document_template linked_document_template
     *
     * @return self
     */
    public function setLinkedDocumentTemplate($linked_document_template)
    {
        if (is_null($linked_document_template)) {
            throw new \InvalidArgumentException('non-nullable linked_document_template cannot be null');
        }
        $this->container['linked_document_template'] = $linked_document_template;

        return $this;
    }

    /**
     * Gets linked_notary
     *
     * @return \Brixion\Kolibri\Model\LinkedRelation|null
     */
    public function getLinkedNotary()
    {
        return $this->container['linked_notary'];
    }

    /**
     * Sets linked_notary
     *
     * @param \Brixion\Kolibri\Model\LinkedRelation|null $linked_notary linked_notary
     *
     * @return self
     */
    public function setLinkedNotary($linked_notary)
    {
        if (is_null($linked_notary)) {
            throw new \InvalidArgumentException('non-nullable linked_notary cannot be null');
        }
        $this->container['linked_notary'] = $linked_notary;

        return $this;
    }

    /**
     * Gets linked_property_managers
     *
     * @return \Brixion\Kolibri\Model\LinkedRelation[]|null
     */
    public function getLinkedPropertyManagers()
    {
        return $this->container['linked_property_managers'];
    }

    /**
     * Sets linked_property_managers
     *
     * @param \Brixion\Kolibri\Model\LinkedRelation[]|null $linked_property_managers linked_property_managers
     *
     * @return self
     */
    public function setLinkedPropertyManagers($linked_property_managers)
    {
        if (is_null($linked_property_managers)) {
            throw new \InvalidArgumentException('non-nullable linked_property_managers cannot be null');
        }
        $this->container['linked_property_managers'] = $linked_property_managers;

        return $this;
    }

    /**
     * Gets linked_vendors
     *
     * @return \Brixion\Kolibri\Model\LinkedRelation[]|null
     */
    public function getLinkedVendors()
    {
        return $this->container['linked_vendors'];
    }

    /**
     * Sets linked_vendors
     *
     * @param \Brixion\Kolibri\Model\LinkedRelation[]|null $linked_vendors linked_vendors
     *
     * @return self
     */
    public function setLinkedVendors($linked_vendors)
    {
        if (is_null($linked_vendors)) {
            throw new \InvalidArgumentException('non-nullable linked_vendors cannot be null');
        }
        $this->container['linked_vendors'] = $linked_vendors;

        return $this;
    }

    /**
     * Gets list_of_goods
     *
     * @return \Brixion\Kolibri\Model\ListOfGoodsValue|null
     */
    public function getListOfGoods()
    {
        return $this->container['list_of_goods'];
    }

    /**
     * Sets list_of_goods
     *
     * @param \Brixion\Kolibri\Model\ListOfGoodsValue|null $list_of_goods list_of_goods
     *
     * @return self
     */
    public function setListOfGoods($list_of_goods)
    {
        if (is_null($list_of_goods)) {
            throw new \InvalidArgumentException('non-nullable list_of_goods cannot be null');
        }
        $this->container['list_of_goods'] = $list_of_goods;

        return $this;
    }

    /**
     * Gets md5_hash_generated_document
     *
     * @return string|null
     */
    public function getMd5HashGeneratedDocument()
    {
        return $this->container['md5_hash_generated_document'];
    }

    /**
     * Sets md5_hash_generated_document
     *
     * @param string|null $md5_hash_generated_document md5_hash_generated_document
     *
     * @return self
     */
    public function setMd5HashGeneratedDocument($md5_hash_generated_document)
    {
        if (is_null($md5_hash_generated_document)) {
            throw new \InvalidArgumentException('non-nullable md5_hash_generated_document cannot be null');
        }
        $this->container['md5_hash_generated_document'] = $md5_hash_generated_document;

        return $this;
    }

    /**
     * Gets name
     *
     * @return string|null
     */
    public function getName()
    {
        return $this->container['name'];
    }

    /**
     * Sets name
     *
     * @param string|null $name name
     *
     * @return self
     */
    public function setName($name)
    {
        if (is_null($name)) {
            throw new \InvalidArgumentException('non-nullable name cannot be null');
        }
        $this->container['name'] = $name;

        return $this;
    }

    /**
     * Gets number_of_signings
     *
     * @return int|null
     */
    public function getNumberOfSignings()
    {
        return $this->container['number_of_signings'];
    }

    /**
     * Sets number_of_signings
     *
     * @param int|null $number_of_signings number_of_signings
     *
     * @return self
     */
    public function setNumberOfSignings($number_of_signings)
    {
        if (is_null($number_of_signings)) {
            throw new \InvalidArgumentException('non-nullable number_of_signings cannot be null');
        }
        $this->container['number_of_signings'] = $number_of_signings;

        return $this;
    }

    /**
     * Gets url
     *
     * @return string|null
     */
    public function getUrl()
    {
        return $this->container['url'];
    }

    /**
     * Sets url
     *
     * @param string|null $url url
     *
     * @return self
     */
    public function setUrl($url)
    {
        if (is_null($url)) {
            throw new \InvalidArgumentException('non-nullable url cannot be null');
        }
        $this->container['url'] = $url;

        return $this;
    }

    /**
     * Gets vendors_signing_info
     *
     * @return \Brixion\Kolibri\Model\SigningInfo|null
     */
    public function getVendorsSigningInfo()
    {
        return $this->container['vendors_signing_info'];
    }

    /**
     * Sets vendors_signing_info
     *
     * @param \Brixion\Kolibri\Model\SigningInfo|null $vendors_signing_info vendors_signing_info
     *
     * @return self
     */
    public function setVendorsSigningInfo($vendors_signing_info)
    {
        if (is_null($vendors_signing_info)) {
            throw new \InvalidArgumentException('non-nullable vendors_signing_info cannot be null');
        }
        $this->container['vendors_signing_info'] = $vendors_signing_info;

        return $this;
    }

    /**
     * Gets blob_details
     *
     * @return \Brixion\Kolibri\Model\DocumentSessionBlob|null
     */
    public function getBlobDetails()
    {
        return $this->container['blob_details'];
    }

    /**
     * Sets blob_details
     *
     * @param \Brixion\Kolibri\Model\DocumentSessionBlob|null $blob_details blob_details
     *
     * @return self
     */
    public function setBlobDetails($blob_details)
    {
        if (is_null($blob_details)) {
            throw new \InvalidArgumentException('non-nullable blob_details cannot be null');
        }
        $this->container['blob_details'] = $blob_details;

        return $this;
    }

    /**
     * Gets date_time_created
     *
     * @return \DateTime
     */
    public function getDateTimeCreated()
    {
        return $this->container['date_time_created'];
    }

    /**
     * Sets date_time_created
     *
     * @param \DateTimeInterface $date_time_created date_time_created
     *
     * @return self
     */
    public function setDateTimeCreated($date_time_created)
    {
        if (is_null($date_time_created)) {
            throw new \InvalidArgumentException('non-nullable date_time_created cannot be null');
        }
        $this->container['date_time_created'] = $date_time_created;

        return $this;
    }

    /**
     * Gets date_time_modified
     *
     * @return \DateTime
     */
    public function getDateTimeModified()
    {
        return $this->container['date_time_modified'];
    }

    /**
     * Sets date_time_modified
     *
     * @param \DateTimeInterface $date_time_modified date_time_modified
     *
     * @return self
     */
    public function setDateTimeModified($date_time_modified)
    {
        if (is_null($date_time_modified)) {
            throw new \InvalidArgumentException('non-nullable date_time_modified cannot be null');
        }
        $this->container['date_time_modified'] = $date_time_modified;

        return $this;
    }

    /**
     * Gets is_active
     *
     * @return bool
     */
    public function getIsActive()
    {
        return $this->container['is_active'];
    }

    /**
     * Sets is_active
     *
     * @param bool $is_active is_active
     *
     * @return self
     */
    public function setIsActive($is_active)
    {
        if (is_null($is_active)) {
            throw new \InvalidArgumentException('non-nullable is_active cannot be null');
        }
        $this->container['is_active'] = $is_active;

        return $this;
    }

    /**
     * Gets is_new
     *
     * @return bool
     */
    public function getIsNew()
    {
        return $this->container['is_new'];
    }

    /**
     * Sets is_new
     *
     * @param bool $is_new is_new
     *
     * @return self
     */
    public function setIsNew($is_new)
    {
        if (is_null($is_new)) {
            throw new \InvalidArgumentException('non-nullable is_new cannot be null');
        }
        $this->container['is_new'] = $is_new;

        return $this;
    }

    /**
     * Gets linked_created_by
     *
     * @return \Brixion\Kolibri\Model\LinkedEmployee|null
     */
    public function getLinkedCreatedBy()
    {
        return $this->container['linked_created_by'];
    }

    /**
     * Sets linked_created_by
     *
     * @param \Brixion\Kolibri\Model\LinkedEmployee|null $linked_created_by linked_created_by
     *
     * @return self
     */
    public function setLinkedCreatedBy($linked_created_by)
    {
        if (is_null($linked_created_by)) {
            throw new \InvalidArgumentException('non-nullable linked_created_by cannot be null');
        }
        $this->container['linked_created_by'] = $linked_created_by;

        return $this;
    }

    /**
     * Gets linked_modified_by
     *
     * @return \Brixion\Kolibri\Model\LinkedEmployee|null
     */
    public function getLinkedModifiedBy()
    {
        return $this->container['linked_modified_by'];
    }

    /**
     * Sets linked_modified_by
     *
     * @param \Brixion\Kolibri\Model\LinkedEmployee|null $linked_modified_by linked_modified_by
     *
     * @return self
     */
    public function setLinkedModifiedBy($linked_modified_by)
    {
        if (is_null($linked_modified_by)) {
            throw new \InvalidArgumentException('non-nullable linked_modified_by cannot be null');
        }
        $this->container['linked_modified_by'] = $linked_modified_by;

        return $this;
    }

    /**
     * Gets real_estate_agency_id
     *
     * @return string
     */
    public function getRealEstateAgencyId()
    {
        return $this->container['real_estate_agency_id'];
    }

    /**
     * Sets real_estate_agency_id
     *
     * @param string $real_estate_agency_id real_estate_agency_id
     *
     * @return self
     */
    public function setRealEstateAgencyId($real_estate_agency_id)
    {
        if (is_null($real_estate_agency_id)) {
            throw new \InvalidArgumentException('non-nullable real_estate_agency_id cannot be null');
        }
        $this->container['real_estate_agency_id'] = $real_estate_agency_id;

        return $this;
    }

    /**
     * Gets id
     *
     * @return string
     */
    public function getId()
    {
        return $this->container['id'];
    }

    /**
     * Sets id
     *
     * @param string $id id
     *
     * @return self
     */
    public function setId($id)
    {
        if (is_null($id)) {
            throw new \InvalidArgumentException('non-nullable id cannot be null');
        }

        if ((mb_strlen($id) < 1)) {
            throw new \InvalidArgumentException('invalid length for $id when calling DocumentSession., must be bigger than or equal to 1.');
        }

        $this->container['id'] = $id;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer $offset Offset
     *
     * @return boolean
     */
    public function offsetExists($offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet($offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer $offset Offset
     *
     * @return void
     */
    public function offsetUnset($offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT,
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}
