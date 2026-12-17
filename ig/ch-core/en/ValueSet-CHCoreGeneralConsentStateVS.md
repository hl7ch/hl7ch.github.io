# CH Core General Consent State - CH Core (R4) v7.0.0

## ValueSet: CH Core General Consent State 

 **References** 

* [CH Core General Consent](StructureDefinition-CHCoreGeneralConsent.md)

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "CHCoreGeneralConsentStateVS",
  "url" : "http://fhir.ch/ig/ch-core/ValueSet/CHCoreGeneralConsentStateVS",
  "version" : "7.0.0",
  "name" : "CHCoreGeneralConsentStateVS",
  "title" : "CH Core General Consent State",
  "status" : "active",
  "date" : "2026-12-17T20:20:02+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/"
    }]
  },
  {
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch/",
      "use" : "work"
    }]
  }],
  "description" : "Allowed status values for CH Core General Consent: only active and inactive.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://hl7.org/fhir/consent-state-codes",
      "version" : "4.0.1",
      "concept" : [{
        "code" : "active"
      },
      {
        "code" : "inactive"
      }]
    }]
  }
}

```
