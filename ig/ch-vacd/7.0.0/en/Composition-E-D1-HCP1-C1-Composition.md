# Administration Document Composition E-D1-HCP1-C1 - CH VACD (R4) v7.0.0

## Example Composition: Administration Document Composition E-D1-HCP1-C1



## Resource Content

```json
{
  "resourceType" : "Composition",
  "id" : "E-D1-HCP1-C1-Composition",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-immunization-administration"]
  },
  "language" : "fr-CH",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:0b2c85af-aea2-4052-8cc2-09ce6e11bf24"
  },
  "status" : "final",
  "type" : {
    "coding" : [{
      "system" : "http://snomed.info/sct",
      "code" : "41000179103",
      "display" : "Immunization record"
    }]
  },
  "category" : [{
    "coding" : [{
      "system" : "urn:oid:2.16.756.5.30.1.127.3.10.10",
      "code" : "urn:che:epr:ch-vacd:immunization-administration:2022"
    }]
  }],
  "subject" : {
    "reference" : "Patient/TC-patient"
  },
  "date" : "2021-06-08T10:00:00.390+02:00",
  "author" : [{
    "reference" : "PractitionerRole/TC-HCP1-ORG1-ROLE-author"
  }],
  "title" : "Vaccin administré",
  "confidentiality" : "N",
  "_confidentiality" : {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epr-confidentialitycode",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "17621005",
          "display" : "Normal (qualifier value)"
        }]
      }
    }]
  },
  "custodian" : {
    "reference" : "Organization/TC-ORG1"
  },
  "section" : [{
    "id" : "administration",
    "title" : "Liste Vaccin administré",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11369-6",
        "display" : "Hx of Immunization"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"fr-CH\" lang=\"fr-CH\"><p><b>Code: </b><span>Hx of Immunization (http://loinc.org#11369-6)</span></p><p><b>Entries:</b></p><table><tr><td><a href=\"Immunization-TCE01-IMMUN1-fr.html\">Immunization/TCE01-IMMUN1-fr</a></td></tr><tr><td><a href=\"Immunization-TCE01-IMMUN2-fr.html\">Immunization/TCE01-IMMUN2-fr</a></td></tr></table></div>"
    },
    "entry" : [{
      "reference" : "Immunization/TCE01-IMMUN1-fr"
    },
    {
      "reference" : "Immunization/TCE01-IMMUN2-fr"
    }]
  }]
}

```
