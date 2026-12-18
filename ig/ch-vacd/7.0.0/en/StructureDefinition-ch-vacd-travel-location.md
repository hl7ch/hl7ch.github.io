# CH VACD Travel Location - CH VACD (R4) v7.0.0

## Resource Profile: CH VACD Travel Location 

**Usages:**

* Use this Profile: [CH VACD Message Immunization Recommendation Request](StructureDefinition-ch-vacd-recommendation-request-message.md)
* Refer to this Profile: [CH VACD Immunization Recommendation Request MessageHeader](StructureDefinition-ch-vacd-recommendation-request-messageheader.md) and [CH VACD Travel Information](StructureDefinition-ch-vacd-travel-information.md)
* Examples for this Profile: [Panama Reise](Location-8-10-Condition-Travel-Location.md)
* CapabilityStatements using this Profile: [CH VACD FHIR API CapabilityStatement for server](CapabilityStatement-ch-vacd-api-capstmt-srv.md)

You can also check for [usages in the FHIR IG Statistics](https://packages2.fhir.org/xig/resource/ch.fhir.ig.ch-vacd|current/StructureDefinition/StructureDefinition-ch-vacd-travel-location.json)

### Formal Views of Profile Content

 [Description Differentials, Snapshots, and other representations](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#structure-definitions). 

 

Other representations of profile: [CSV](../StructureDefinition-ch-vacd-travel-location.csv), [Excel](../StructureDefinition-ch-vacd-travel-location.xlsx), [Schematron](../StructureDefinition-ch-vacd-travel-location.sch) 



## Resource Content

```json
{
  "resourceType" : "StructureDefinition",
  "id" : "ch-vacd-travel-location",
  "url" : "http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-location",
  "version" : "7.0.0",
  "name" : "CHVACDTravelLocation",
  "title" : "CH VACD Travel Location",
  "status" : "active",
  "date" : "2026-12-18T10:46:50+00:00",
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
    },
    {
      "system" : "email",
      "value" : "tc@hl7.ch",
      "use" : "work"
    }]
  }],
  "description" : "Travel Location for ImmunizationRecommendation for travel vaccinations.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CHE"
    }]
  }],
  "copyright" : "CC0-1.0",
  "fhirVersion" : "4.0.1",
  "mapping" : [{
    "identity" : "rim",
    "uri" : "http://hl7.org/v3",
    "name" : "RIM Mapping"
  },
  {
    "identity" : "w5",
    "uri" : "http://hl7.org/fhir/fivews",
    "name" : "FiveWs Pattern Mapping"
  }],
  "kind" : "resource",
  "abstract" : false,
  "type" : "Location",
  "baseDefinition" : "http://hl7.org/fhir/StructureDefinition/Location",
  "derivation" : "constraint",
  "differential" : {
    "element" : [{
      "id" : "Location.status",
      "path" : "Location.status",
      "min" : 1,
      "patternCode" : "active"
    },
    {
      "id" : "Location.mode",
      "path" : "Location.mode",
      "patternCode" : "instance"
    },
    {
      "id" : "Location.type",
      "path" : "Location.type",
      "max" : "0"
    },
    {
      "id" : "Location.telecom",
      "path" : "Location.telecom",
      "max" : "0"
    },
    {
      "id" : "Location.address",
      "path" : "Location.address",
      "min" : 1,
      "type" : [{
        "code" : "Address",
        "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-travel-location-address"]
      }]
    },
    {
      "id" : "Location.physicalType",
      "path" : "Location.physicalType",
      "max" : "0"
    },
    {
      "id" : "Location.managingOrganization",
      "path" : "Location.managingOrganization",
      "max" : "0"
    },
    {
      "id" : "Location.partOf",
      "path" : "Location.partOf",
      "max" : "0"
    },
    {
      "id" : "Location.hoursOfOperation",
      "path" : "Location.hoursOfOperation",
      "max" : "0"
    },
    {
      "id" : "Location.availabilityExceptions",
      "path" : "Location.availabilityExceptions",
      "max" : "0"
    },
    {
      "id" : "Location.endpoint",
      "path" : "Location.endpoint",
      "max" : "0"
    }]
  }
}

```
