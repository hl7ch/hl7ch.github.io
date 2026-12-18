# Cognitive disability types - CH EMR (R4) v1.0.0

## ValueSet: Cognitive disability types 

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
  "id" : "ch-emr-cognitive-disability-types-vs",
  "url" : "http://fhir.ch/ig/ch-emr/ValueSet/ch-emr-cognitive-disability-types-vs",
  "version" : "1.0.0",
  "name" : "ChEmrCognitiveDisabilityTypesVS",
  "title" : "Cognitive disability types",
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
  "description" : "Value set of SNOMED CT codes for cognitive disabilities, based on the eNotfallpass concept (eHealth Suisse, Konzept eNotfallpass, section 3.4.9 'Kognitive Beeinträchtigung'). It lists explicit codes, without descendants, for impaired cognition, intellectual functioning disability, intellectual disability, dementia, autism spectrum disorder, schizophrenia, anxiety disorder and senility. It is not bound to any profile element. It is provided as implementer help: when a Condition in the Functional Status section of the Emergency Record has a code in this value set, the disability can be classified as cognitive and rendered accordingly for users.",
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
        "code" : "52448006",
        "display" : "Dementia"
      },
      {
        "code" : "26929004",
        "display" : "Alzheimer's disease"
      },
      {
        "code" : "429998004",
        "display" : "Vascular dementia"
      },
      {
        "code" : "1363185006",
        "display" : "Dementia due to Lewy body disease"
      },
      {
        "code" : "230270009",
        "display" : "Frontotemporal dementia"
      },
      {
        "code" : "386806002",
        "display" : "Impaired cognition"
      },
      {
        "code" : "228156007",
        "display" : "Intellectual functioning disability"
      },
      {
        "code" : "110359009",
        "display" : "Intellectual disability"
      },
      {
        "code" : "86765009",
        "display" : "Mild intellectual disability"
      },
      {
        "code" : "61152003",
        "display" : "Moderate intellectual disability"
      },
      {
        "code" : "40700009",
        "display" : "Severe intellectual disability"
      },
      {
        "code" : "31216003",
        "display" : "Profound intellectual disability"
      },
      {
        "code" : "35919005",
        "display" : "Autism spectrum disorder"
      },
      {
        "code" : "58214004",
        "display" : "Schizophrenia"
      },
      {
        "code" : "197480006",
        "display" : "Anxiety disorder"
      },
      {
        "code" : "271873000",
        "display" : "Senility"
      }]
    }]
  }
}

```
