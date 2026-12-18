# Physical disability types - CH EMR (R4) v1.0.0

## ValueSet: Physical disability types 

 **References** 

This value set is not used here; it may be used elsewhere (e.g. specifications and/or implementations that use this content)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "ch-emr-physical-disability-types-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-physical-disability-types-vs",
  "version" : "1.0.0",
  "name" : "ChEmrPhysicalDisabilityTypesVS",
  "title" : "Physical disability types",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-05-26",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  }],
  "description" : "Value set of SNOMED CT codes for physical disabilities, as defined in the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.14 'Physische Beeinträchtigung'): Sehbehinderung 397540003 |Visual impairment|, Hörbehinderung 15188001 |Hearing loss|, Gehbehinderung 228158008 |Walking disability|, Cerebralparese 128188000 |Cerebral palsy| and Neuromuskuläre Erkrankung 257277002 |Myoneural disorder|. The concept deliberately combines sensory impairments, a functional limitation and diagnoses; descendants are not included. It is not bound to any profile element. It is provided as implementer help: when a Condition in the Functional Status section of the Emergency Record has a code in this value set, the disability can be classified as physical and rendered accordingly for users.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "397540003"
      },
      {
        "code" : "15188001"
      },
      {
        "code" : "128188000"
      },
      {
        "code" : "257277002"
      },
      {
        "code" : "228158008"
      }]
    }]
  }
}

```
