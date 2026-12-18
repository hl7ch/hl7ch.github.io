# 2.3 Composition Vaccination Record - CH VACD (R4) v7.0.0

## Example Composition: 2.3 Composition Vaccination Record

Language: en-US

Profile: [CH VACD VaccinationRecord Composition](StructureDefinition-ch-vacd-composition-vaccination-record.md)

**identifier**: [Uniform Resource Identifier (URI)](http://terminology.hl7.org/7.2.0/NamingSystem-uri.html)/urn:uuid:00ae697d-3635-4c21-af13-4eaa8018c135

**status**: Final

**type**: Immunization record

**category**: CH VACD Vaccination Record

**date**: 2021-06-01 00:00:00+0200

**author**: [Allzeit Bereit (urn:oid:2.51.1.3#GLN#7601888888884) at Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)](PractitionerRole-6-1-PractitionerRole.md)

**title**: Vaccination Record

**confidentiality**: normal

**custodian**: [Gruppenpraxis CH (urn:oid:2.51.1.3#GLN#7601888888884)](Organization-5-1-Organization.md)



## Resource Content

```json
{
  "resourceType" : "Composition",
  "id" : "2-3-VaccinationRecordComposition",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-vacd/StructureDefinition/ch-vacd-composition-vaccination-record"]
  },
  "language" : "en-US",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:00ae697d-3635-4c21-af13-4eaa8018c135"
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
      "code" : "urn:che:epr:ch-vacd:vaccination-record:2022"
    }]
  }],
  "subject" : {
    "reference" : "Patient/3-1-Patient"
  },
  "date" : "2021-06-01T00:00:00+02:00",
  "author" : [{
    "reference" : "PractitionerRole/6-1-PractitionerRole"
  }],
  "title" : "Vaccination Record",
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
    "reference" : "Organization/5-1-Organization"
  },
  "section" : [{
    "id" : "administration",
    "title" : "Immunization Administration",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11369-6",
        "display" : "Hx of Immunization"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en-US\" lang=\"en-US\">This is the section containing all immunization entries.</div>"
    },
    "entry" : [{
      "reference" : "Immunization/7-2-Immunization"
    },
    {
      "reference" : "Immunization/7-3-Immunization"
    },
    {
      "reference" : "Immunization/7-4-Immunization"
    },
    {
      "reference" : "Immunization/7-5-Immunization"
    },
    {
      "reference" : "Immunization/7-6-Immunization"
    }]
  },
  {
    "id" : "medicalproblems",
    "title" : "Other Relevant Observations",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11450-4",
        "display" : "Problem list Reported"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en-US\" lang=\"en-US\">This is the section containing the medical problem entries.</div>"
    },
    "entry" : [{
      "reference" : "Condition/8-2-Condition"
    },
    {
      "reference" : "Condition/8-3-Condition"
    }]
  },
  {
    "id" : "sectionIlnessesUndergondeForImmunization1",
    "title" : "Undergone illnesses for immunization",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "11348-0",
        "display" : "Hx of Past illness"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en-US\" lang=\"en-US\">This is the section containing the undergone illnesses for immunization entries.</div>"
    },
    "entry" : [{
      "reference" : "Condition/8-4-Condition"
    }]
  },
  {
    "id" : "allergies",
    "title" : "Allergies",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "48765-2",
        "display" : "Allergies and adverse reactions Document"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en-US\" lang=\"en-US\">This is the section containing the allergy entries.</div>"
    },
    "entry" : [{
      "reference" : "AllergyIntolerance/11-1-AllergyIntolerance"
    },
    {
      "reference" : "AllergyIntolerance/11-2-AllergyIntolerance"
    }]
  },
  {
    "id" : "sectionLab1",
    "title" : "Lab",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "18727-8",
        "display" : "Serology studies (set)"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"en-US\" lang=\"en-US\">This is the section containing the lab entries.</div>"
    },
    "entry" : [{
      "reference" : "Observation/9-1-Observation"
    }]
  },
  {
    "id" : "Annotation",
    "title" : "Comments",
    "code" : {
      "coding" : [{
        "system" : "http://loinc.org",
        "code" : "48767-8",
        "display" : "Annotation comment Imp"
      }]
    },
    "text" : {
      "status" : "generated",
      "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\">This is the section containing all immunization entries.</div>"
    }
  }]
}

```
