# EX-Bundle - CH EMR (R4) v1.0.0

## Example Bundle: EX-Bundle



## Resource Content

```json
{
  "resourceType" : "Bundle",
  "id" : "EX-Bundle",
  "meta" : {
    "lastUpdated" : "2024-09-10T10:00:00+02:00",
    "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-bundle"]
  },
  "language" : "de-CH",
  "identifier" : {
    "system" : "urn:ietf:rfc:3986",
    "value" : "urn:uuid:7afc1e97-67f8-49a8-91f5-46af596d0609"
  },
  "type" : "document",
  "timestamp" : "2025-09-10T08:00:00+02:00",
  "entry" : [{
    "fullUrl" : "http://fhir.ch/ig/emr/Composition/EX-Composition",
    "resource" : {
      "resourceType" : "Composition",
      "id" : "EX-Composition",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-composition"]
      },
      "language" : "de-CH",
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\" xml:lang=\"de-CH\" lang=\"de-CH\"><a name=\"Composition_EX-Composition\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Composition EX-Composition</b></p><a name=\"EX-Composition\"> </a><a name=\"hcEX-Composition\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\">Language: de-CH</p><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-composition.html\">CH Emergency Record Composition</a></p></div><p><b>identifier</b>: <a href=\"http://terminology.hl7.org/7.1.0/NamingSystem-uri.html\" title=\"As defined by RFC 3986 (http://www.ietf.org/rfc/rfc3986.txt)(with many schemes defined in many RFCs). For OIDs and UUIDs, use the URN form (urn:oid:(note: lowercase) and urn:uuid:). See http://www.ietf.org/rfc/rfc3001.txt and http://www.ietf.org/rfc/rfc4122.txt \r\n\r\nThis oid is used as an identifier II.root to indicate the the extension is an absolute URI (technically, an IRI). Typically, this is used for OIDs and GUIDs. Note that when this OID is used with OIDs and GUIDs, the II.extension should start with urn:oid or urn:uuid: \r\n\r\nNote that this OID is created to aid with interconversion between CDA and FHIR - FHIR uses urn:ietf:rfc:3986 as equivalent to this OID. URIs as identifiers appear more commonly in FHIR.\r\n\r\nThis OID may also be used in CD.codeSystem.\">Uniform Resource Identifier (URI)</a>/urn:uuid:7afc1e97-67f8-49a8-91f5-46af596d0609</p><p><b>status</b>: Final</p><p><b>type</b>: <span title=\"Codes:{http://loinc.org 60591-5}\">Patient summary Document</span></p><p><b>date</b>: 2025-09-10 08:00:00+0200</p><p><b>author</b>: <a href=\"PractitionerRole-EX-PractitionerRole.html\">Dr. med. Sarah Huber: Ärztin at Gynäkologie Praxis Basel</a></p><p><b>title</b>: Elektronischer Notfallpass - Anna Schmidt</p><p><b>confidentiality</b>: normal</p></div>"
      },
      "identifier" : {
        "system" : "urn:ietf:rfc:3986",
        "value" : "urn:uuid:7afc1e97-67f8-49a8-91f5-46af596d0609"
      },
      "status" : "final",
      "type" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "60591-5"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "date" : "2025-09-10T08:00:00+02:00",
      "author" : [{
        "reference" : "PractitionerRole/EX-PractitionerRole"
      }],
      "title" : "Elektronischer Notfallpass - Anna Schmidt",
      "confidentiality" : "N",
      "_confidentiality" : {
        "extension" : [{
          "url" : "http://fhir.ch/ig/ch-core/StructureDefinition/ch-ext-epr-confidentialitycode",
          "valueCodeableConcept" : {
            "coding" : [{
              "system" : "http://snomed.info/sct",
              "code" : "17621005"
            }]
          }
        }]
      },
      "section" : [{
        "title" : "Notfallkontakte",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "56864-2"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Peter Schmidt (Ehemann) +41 44 321 65 87</p></div>"
        },
        "entry" : [{
          "reference" : "RelatedPerson/EX-RelatedPerson"
        }]
      },
      {
        "title" : "Behandelnde Gesundheitsfachperson",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "85847-2"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Dr. med. Sarah Huber - Gynecologist (GLN: 7601007922000)</p></div>"
        },
        "entry" : [{
          "reference" : "Practitioner/EX-Practitioner"
        }]
      },
      {
        "title" : "Medikation",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "10160-0"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Metformin 500mg 1-0-1</li></ul></div>"
        },
        "entry" : [{
          "reference" : "MedicationStatement/EX-MedicationStatement"
        }]
      },
      {
        "title" : "Impfungen",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "11369-6"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>COVID-19: 12.09.2024</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Immunization/EX-Immunization"
        }]
      },
      {
        "title" : "Allergien und Unverträglichkeiten",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "48765-2"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Kontrastmittelallergie</li></ul></div>"
        },
        "entry" : [{
          "reference" : "AllergyIntolerance/EX-AllergyIntolerance"
        }]
      },
      {
        "title" : "Problemliste",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "11450-4"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Diabetes mellitus Typ 2</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Condition/EX-Condition"
        }]
      },
      {
        "title" : "Patientenverfügung und Ärztliche Notfallanordnungen",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "42348-3"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Patientenverfügung:</p><ul><li>Patientenverfügung im Schlafzimmer</li><li>Reanimation: ja (gemäss Patientenverfügung)</li></ul></div>"
        },
        "entry" : [{
          "reference" : "DocumentReference/EX-AdvanceDirective"
        },
        {
          "reference" : "Consent/EX-Consent-Resuscitation"
        }]
      },
      {
        "title" : "Warnhinweise",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "104605-1"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Reanimationsstatus:</p><ul><li>For attempted cardiopulmonary resuscitation (gemäss Patientenverfügung)</li></ul><p>Risiken für Behandelnde:</p><ul><li>Viral hepatitis type B</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Flag/EX-Resuscitation"
        },
        {
          "reference" : "Flag/EX-RiskToHealthcarePersonnel"
        }]
      },
      {
        "title" : "Andere Dokumente",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "55108-5"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Organspendeausweis: Organspendeausweis ist im Portemonnaie</li></ul></div>"
        },
        "entry" : [{
          "reference" : "DocumentReference/EX-DocumentReferences"
        }]
      },
      {
        "title" : "Implantate",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "46264-8"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Implantate:</p><ul><li>Herzschrittmacher</li></ul></div>"
        },
        "entry" : [{
          "reference" : "DeviceUseStatement/EX-DeviceUseStatement"
        }]
      },
      {
        "title" : "Schwangerschaft",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "10162-6"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><p>Schwangerschaft:</p><ul><li>Ja</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Observation/EX-Pregnancy"
        }]
      },
      {
        "title" : "Funktionsstatus",
        "code" : {
          "coding" : [{
            "system" : "http://loinc.org",
            "code" : "47420-5"
          }]
        },
        "text" : {
          "status" : "generated",
          "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><ul><li>Demenz</li><li>Gehbehinderung</li></ul></div>"
        },
        "entry" : [{
          "reference" : "Condition/EX-Condition-CognitiveDisability"
        },
        {
          "reference" : "Condition/EX-Condition-PhysicalDisability"
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Patient/EX-Patient",
    "resource" : {
      "resourceType" : "Patient",
      "id" : "EX-Patient",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-patient"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Patient_EX-Patient\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Patient EX-Patient</b></p><a name=\"EX-Patient\"> </a><a name=\"hcEX-Patient\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-patient.html\">CH IPS Patient</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the Patient\">Contact Detail</td><td colspan=\"3\"><ul><li><a href=\"tel:+41321234567\">+41 32 123 45 67</a></li><li><a href=\"tel:+41795856543\">+41 79 585 65 43</a></li><li><a href=\"mailto:anna.schmidt@example.ch\">anna.schmidt@example.ch</a></li><li>Musterstrasse 123 Zürich 8001 CH </li></ul></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Language spoken\">Language:</td><td colspan=\"3\"><span title=\"Codes:{urn:ietf:bcp:47 de}\">German</span> (preferred)</td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.16.756.5.30.1.123.100.1.1.1",
        "value" : "80756015090002647590"
      }],
      "name" : [{
        "family" : "Schmidt",
        "given" : ["Anna"]
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 32 123 45 67",
        "use" : "home"
      },
      {
        "system" : "phone",
        "value" : "+41 79 585 65 43",
        "use" : "mobile"
      },
      {
        "system" : "email",
        "value" : "anna.schmidt@example.ch"
      }],
      "gender" : "female",
      "birthDate" : "1992-03-15",
      "address" : [{
        "line" : ["Musterstrasse 123"],
        "city" : "Zürich",
        "postalCode" : "8001",
        "country" : "CH"
      }],
      "communication" : [{
        "language" : {
          "coding" : [{
            "system" : "urn:ietf:bcp:47",
            "code" : "de"
          }]
        },
        "preferred" : true
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/RelatedPerson/EX-RelatedPerson",
    "resource" : {
      "resourceType" : "RelatedPerson",
      "id" : "EX-RelatedPerson",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-relatedperson"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"RelatedPerson_EX-RelatedPerson\"> </a><p class=\"res-header-id\"><b>Generated Narrative: RelatedPerson EX-RelatedPerson</b></p><a name=\"EX-RelatedPerson\"> </a><a name=\"hcEX-RelatedPerson\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-relatedperson.html\">CH Emergency Record RelatedPerson</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Peter Schmidt (official) - husband</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Record is active\">Active:</td><td>true</td><td style=\"background-color: #f3f5da\" title=\"Administrative gender\">Gender:</td><td>Male</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Date of birth\">Date of Birth:</td><td colspan=\"3\">1975-09-22</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The patient this person is related to\">Patient:</td><td colspan=\"3\"><a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The nature of the relationship between the patient and the related person\">Relationship:</td><td colspan=\"3\"><span title=\"Codes:{http://terminology.hl7.org/CodeSystem/v3-RoleCode HUSB}\">husband</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the Related Person\">Contact Detail</td><td colspan=\"3\"><ul><li><a href=\"tel:+41443216587\">+41 44 321 65 87</a></li><li><a href=\"tel:+41798765432\">+41 79 876 54 32</a></li><li><a href=\"mailto:peter.schmidt@example.ch\">peter.schmidt@example.ch</a></li><li>Musterstrasse 123 Zürich 8001 CH (home)</li></ul></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Language spoken\">Language:</td><td colspan=\"3\"><span title=\"Codes:{urn:ietf:bcp:47 de}\">German</span> (preferred)</td></tr></table></div>"
      },
      "active" : true,
      "patient" : {
        "reference" : "Patient/EX-Patient"
      },
      "relationship" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/v3-RoleCode",
          "code" : "HUSB",
          "display" : "husband"
        }]
      }],
      "name" : [{
        "use" : "official",
        "family" : "Schmidt",
        "given" : ["Peter"]
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 44 321 65 87",
        "use" : "home",
        "rank" : 1
      },
      {
        "system" : "phone",
        "value" : "+41 79 876 54 32",
        "use" : "mobile",
        "rank" : 2
      },
      {
        "system" : "email",
        "value" : "peter.schmidt@example.ch",
        "use" : "home"
      }],
      "gender" : "male",
      "birthDate" : "1975-09-22",
      "address" : [{
        "use" : "home",
        "line" : ["Musterstrasse 123"],
        "city" : "Zürich",
        "postalCode" : "8001",
        "country" : "CH"
      }],
      "communication" : [{
        "language" : {
          "coding" : [{
            "system" : "urn:ietf:bcp:47",
            "code" : "de"
          }]
        },
        "preferred" : true
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Practitioner/EX-Practitioner",
    "resource" : {
      "resourceType" : "Practitioner",
      "id" : "EX-Practitioner",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitioner"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Practitioner_EX-Practitioner\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Practitioner EX-Practitioner</b></p><a name=\"EX-Practitioner\"> </a><a name=\"hcEX-Practitioner\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitioner.html\">CH IPS Practitioner</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Administrative gender\">Gender:</td><td colspan=\"3\">Female</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the Practitioner\">Contact Detail</td><td colspan=\"3\"><ul><li><a href=\"tel:+41612652525\">+41 61 265 25 25</a></li><li><a href=\"mailto:s.huber@gynpraxis-basel.ch\">s.huber@gynpraxis-basel.ch</a></li><li>Petersgraben 4 Basel 4051 CH </li></ul></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Certification, licensure, or training pertaining to the provision of care\">Qualification:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 394586005}\">Gynäkologie und Geburtshilfe</span><ul><li>Valid Period: 2005-01-01 --&gt; (ongoing)</li><li>Issued By: Schweizerische Gesellschaft für Gynäkologie und Geburtshilfe (SGGG)</li></ul></td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601007922000"
      }],
      "name" : [{
        "use" : "official",
        "family" : "Huber",
        "given" : ["Sarah"],
        "prefix" : ["Dr. med."],
        "_prefix" : [{
          "extension" : [{
            "url" : "http://hl7.org/fhir/StructureDefinition/iso21090-EN-qualifier",
            "valueCode" : "AC"
          }]
        }]
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 61 265 25 25",
        "use" : "work"
      },
      {
        "system" : "email",
        "value" : "s.huber@gynpraxis-basel.ch",
        "use" : "work"
      }],
      "address" : [{
        "line" : ["Petersgraben 4"],
        "city" : "Basel",
        "postalCode" : "4051",
        "country" : "CH"
      }],
      "gender" : "female",
      "qualification" : [{
        "code" : {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "394586005"
          }],
          "text" : "Gynäkologie und Geburtshilfe"
        },
        "period" : {
          "start" : "2005-01-01"
        },
        "issuer" : {
          "display" : "Schweizerische Gesellschaft für Gynäkologie und Geburtshilfe (SGGG)"
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Organization/EX-Organization-GynPraxis",
    "resource" : {
      "resourceType" : "Organization",
      "id" : "EX-Organization-GynPraxis",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-organization"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Organization_EX-Organization-GynPraxis\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Organization EX-Organization-GynPraxis</b></p><a name=\"EX-Organization-GynPraxis\"> </a><a name=\"hcEX-Organization-GynPraxis\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-organization.html\">CH IPS Organization</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Gynäkologie Praxis Basel (Gynäkologische Praxis) (urn:oid:2.51.1.3#GLN#7601009110849)</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"The kind(s) of organization that this is\">Type:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 394579002}\">Gynäkologische Praxis</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the organization\">Contact Detail</td><td colspan=\"3\"><ul><li><a href=\"tel:+41612652525\">+41 61 265 25 25</a></li><li><a href=\"mailto:info@gynpraxis-basel.ch\">info@gynpraxis-basel.ch</a></li><li><a href=\"https://www.gynpraxis-basel.ch\">https://www.gynpraxis-basel.ch</a></li><li>Gynäkologie Praxis Basel Petersgraben 4 Basel 4051 CH </li></ul></td></tr></table></div>"
      },
      "identifier" : [{
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601009110849"
      }],
      "type" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "394579002"
        }],
        "text" : "Gynäkologische Praxis"
      }],
      "name" : "Gynäkologie Praxis Basel",
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 61 265 25 25",
        "use" : "work"
      },
      {
        "system" : "email",
        "value" : "info@gynpraxis-basel.ch",
        "use" : "work"
      },
      {
        "system" : "url",
        "value" : "https://www.gynpraxis-basel.ch",
        "use" : "work"
      }],
      "address" : [{
        "line" : ["Gynäkologie Praxis Basel", "Petersgraben 4"],
        "city" : "Basel",
        "postalCode" : "4051",
        "country" : "CH"
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/PractitionerRole/EX-PractitionerRole",
    "resource" : {
      "resourceType" : "PractitionerRole",
      "id" : "EX-PractitionerRole",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-practitionerrole"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"PractitionerRole_EX-PractitionerRole\"> </a><p class=\"res-header-id\"><b>Generated Narrative: PractitionerRole EX-PractitionerRole</b></p><a name=\"EX-PractitionerRole\"> </a><a name=\"hcEX-PractitionerRole\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-practitionerrole.html\">CH IPS PractitionerRole</a></p></div><p style=\"border: 1px #661aff solid; background-color: #e6e6ff; padding: 10px;\">Dr. med. Sarah Huber: Ärztin at Gynäkologie Praxis Basel</p><hr/><table class=\"grid\"><tr><td style=\"background-color: #f3f5da\" title=\"Record is active\">Active:</td><td colspan=\"3\">true</td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The practitioner who is able to provide the services in this role\">Practitioner:</td><td colspan=\"3\"><a href=\"Practitioner-EX-Practitioner.html\">Dr. med. Sarah Huber</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The organization where the practitioner performs the roles\">Organization:</td><td colspan=\"3\"><a href=\"Organization-EX-Organization-GynPraxis.html\">Gynäkologie Praxis Basel</a></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Roles which this practitioner is authorized to perform for the organization\">Role:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 309343006}\">Ärztin</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"The specialties of the practitioner in this role\">Specialty:</td><td colspan=\"3\"><span title=\"Codes:{http://snomed.info/sct 394586005}\">Gynäkologie und Geburtshilfe</span></td></tr><tr><td style=\"background-color: #f3f5da\" title=\"Ways to contact the practitioner in this role\">Contact Detail</td><td colspan=\"3\"><ul><li><a href=\"tel:+41612652525\">+41 61 265 25 25</a></li><li><a href=\"mailto:s.huber@gynpraxis-basel.ch\">s.huber@gynpraxis-basel.ch</a></li></ul></td></tr></table></div>"
      },
      "active" : true,
      "practitioner" : {
        "reference" : "Practitioner/EX-Practitioner",
        "display" : "Dr. med. Sarah Huber"
      },
      "organization" : {
        "reference" : "Organization/EX-Organization-GynPraxis",
        "display" : "Gynäkologie Praxis Basel"
      },
      "code" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "309343006"
        }],
        "text" : "Ärztin"
      }],
      "specialty" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "394586005"
        }],
        "text" : "Gynäkologie und Geburtshilfe"
      }],
      "telecom" : [{
        "system" : "phone",
        "value" : "+41 61 265 25 25",
        "use" : "work"
      },
      {
        "system" : "email",
        "value" : "s.huber@gynpraxis-basel.ch",
        "use" : "work"
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Flag/EX-Resuscitation",
    "resource" : {
      "resourceType" : "Flag",
      "id" : "EX-Resuscitation",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-resuscitation-decision"]
      },
      "text" : {
        "status" : "extensions",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Flag_EX-Resuscitation\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Flag EX-Resuscitation</b></p><a name=\"EX-Resuscitation\"> </a><a name=\"hcEX-Resuscitation\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-flag-resuscitation-decision.html\">CH Emergency Record Flag Resuscitation Decision</a></p></div><p><b>CH EMR Advance Directive Reference</b>: <a href=\"DocumentReference-EX-AdvanceDirective.html\">DocumentReference: status = current; type = Advance directive; category = Advance directive report; date = 2024-01-15 14:30:00+0100; description = Patientenverfügung im Schlafzimmer</a></p><p><b>CH EMR Advance Directive Reference</b>: <a href=\"Consent-EX-Consent-Resuscitation.html\">EX-Consent-Resuscitation</a></p><p><b>status</b>: Active</p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/flag-category advance-directive}\">Advance Directive</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 450475007}\">For cardiopulmonary resuscitation</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>period</b>: 2025-10-08 --&gt; (ongoing)</p><p><b>author</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p></div>"
      },
      "extension" : [{
        "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
        "valueReference" : {
          "reference" : "DocumentReference/EX-AdvanceDirective"
        }
      },
      {
        "url" : "http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-advance-directive-reference",
        "valueReference" : {
          "reference" : "Consent/EX-Consent-Resuscitation"
        }
      }],
      "status" : "active",
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/flag-category",
          "code" : "advance-directive",
          "display" : "Advance Directive"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "450475007"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "period" : {
        "start" : "2025-10-08"
      },
      "author" : {
        "reference" : "Practitioner/EX-Practitioner"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Medication/EX-Metformin",
    "resource" : {
      "resourceType" : "Medication",
      "id" : "EX-Metformin",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-medication"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Medication_EX-Metformin\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Medication EX-Metformin</b></p><a name=\"EX-Metformin\"> </a><a name=\"hcEX-Metformin\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-medication.html\">CH IPS Medication</a></p></div><p><b>code</b>: <span title=\"Codes:{urn:oid:2.51.1.1 7680590990115}\">METFORMIN Axapharm Filmtabl 500 mg</span></p><p><b>form</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 10219000}\">Tablette</span></p><p><b>amount</b>: 50 Tablet (unit of presentation)<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code732936001 = 'Tablet')</span>/1 Package - unit of product usage (qualifier value)<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code1681000175101 = 'Package - unit of product usage')</span></p></div>"
      },
      "code" : {
        "coding" : [{
          "system" : "urn:oid:2.51.1.1",
          "code" : "7680590990115",
          "display" : "METFORMIN Axapharm Filmtabl 500 mg (Blister 50 Stk)"
        }],
        "text" : "METFORMIN Axapharm Filmtabl 500 mg"
      },
      "form" : {
        "coding" : [{
          "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
          "code" : "10219000",
          "display" : "Tablet"
        }],
        "text" : "Tablette"
      },
      "amount" : {
        "numerator" : {
          "value" : 50,
          "unit" : "Tablet (unit of presentation)",
          "system" : "http://snomed.info/sct",
          "code" : "732936001"
        },
        "denominator" : {
          "value" : 1,
          "unit" : "Package - unit of product usage (qualifier value)",
          "system" : "http://snomed.info/sct",
          "code" : "1681000175101"
        }
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/MedicationStatement/EX-MedicationStatement",
    "resource" : {
      "resourceType" : "MedicationStatement",
      "id" : "EX-MedicationStatement",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-medicationstatement"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"MedicationStatement_EX-MedicationStatement\"> </a><p class=\"res-header-id\"><b>Generated Narrative: MedicationStatement EX-MedicationStatement</b></p><a name=\"EX-MedicationStatement\"> </a><a name=\"hcEX-MedicationStatement\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-medicationstatement.html\">CH Emergency Record Medication Statement</a></p></div><p><b>status</b>: Active</p><p><b>medication</b>: <a href=\"Medication-EX-Metformin.html\">Medication METFORMIN Axapharm Filmtabl 500 mg</a></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>effective</b>: 2020-03-03 --&gt; (ongoing)</p><p><b>reasonCode</b>: <span title=\"Codes:\">Diabetes</span></p><blockquote><p><b>dosage</b></p><p><b>patientInstruction</b>: Unzerkaut während oder nach den Mahlzeiten mit ausreichend Flüssigkeit einnehmen</p><p><b>timing</b>: Morning, Evening, Once</p><p><b>route</b>: <span title=\"Codes:{urn:oid:0.4.0.127.0.16.1.1.2.1 20053000}\">zum Einnehmen</span></p><h3>DoseAndRates</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>Dose[x]</b></td></tr><tr><td style=\"display: none\">*</td><td>1 Tablet (unit of presentation)<span style=\"background: LightGoldenRodYellow\"> (Details: SNOMED CT  code732936001 = 'Tablet')</span></td></tr></table></blockquote></div>"
      },
      "status" : "active",
      "medicationReference" : {
        "reference" : "Medication/EX-Metformin"
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "effectivePeriod" : {
        "start" : "2020-03-03"
      },
      "reasonCode" : [{
        "text" : "Diabetes"
      }],
      "dosage" : [{
        "patientInstruction" : "Unzerkaut während oder nach den Mahlzeiten mit ausreichend Flüssigkeit einnehmen",
        "timing" : {
          "repeat" : {
            "boundsPeriod" : {
              "start" : "2020-03-03"
            },
            "when" : ["MORN", "EVE"]
          }
        },
        "route" : {
          "coding" : [{
            "system" : "urn:oid:0.4.0.127.0.16.1.1.2.1",
            "code" : "20053000",
            "display" : "Oral use"
          }],
          "text" : "zum Einnehmen"
        },
        "doseAndRate" : [{
          "doseQuantity" : {
            "value" : 1,
            "unit" : "Tablet (unit of presentation)",
            "system" : "http://snomed.info/sct",
            "code" : "732936001"
          }
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Immunization/EX-Immunization",
    "resource" : {
      "resourceType" : "Immunization",
      "id" : "EX-Immunization",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-immunization"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Immunization_EX-Immunization\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Immunization EX-Immunization</b></p><a name=\"EX-Immunization\"> </a><a name=\"hcEX-Immunization\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-immunization.html\">CH IPS Immunization</a></p></div><p><b>status</b>: Completed</p><p><b>vaccineCode</b>: <span title=\"Codes:{http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-swissmedic-cs 69465}\">Spikevax XBB.1.5 0.10 mg/ml</span></p><p><b>patient</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>occurrence</b>: 2024-09-12 14:15:00+0200</p><p><b>lotNumber</b>: SPX24XBB002</p><h3>Performers</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>Actor</b></td></tr><tr><td style=\"display: none\">*</td><td><a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></td></tr></table><h3>ProtocolApplieds</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>TargetDisease</b></td><td><b>DoseNumber[x]</b></td></tr><tr><td style=\"display: none\">*</td><td><span title=\"Codes:{http://snomed.info/sct 840539006}\">COVID-19</span></td><td>6</td></tr></table></div>"
      },
      "status" : "completed",
      "vaccineCode" : {
        "coding" : [{
          "system" : "http://fhir.ch/ig/ch-vacd/CodeSystem/ch-vacd-swissmedic-cs",
          "code" : "69465",
          "display" : "Spikevax XBB.1.5 0.10 mg/ml"
        }]
      },
      "patient" : {
        "reference" : "Patient/EX-Patient"
      },
      "occurrenceDateTime" : "2024-09-12T14:15:00+02:00",
      "lotNumber" : "SPX24XBB002",
      "performer" : [{
        "actor" : {
          "reference" : "Practitioner/EX-Practitioner"
        }
      }],
      "protocolApplied" : [{
        "targetDisease" : [{
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "840539006"
          }]
        }],
        "doseNumberPositiveInt" : 6
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/AllergyIntolerance/EX-AllergyIntolerance",
    "resource" : {
      "resourceType" : "AllergyIntolerance",
      "id" : "EX-AllergyIntolerance",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-allergyintolerance"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"AllergyIntolerance_EX-AllergyIntolerance\"> </a><p class=\"res-header-id\"><b>Generated Narrative: AllergyIntolerance EX-AllergyIntolerance</b></p><a name=\"EX-AllergyIntolerance\"> </a><a name=\"hcEX-AllergyIntolerance\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-allergyintolerance.html\">CH IPS AllergyIntolerance</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/allergyintolerance-verification confirmed}\">Confirmed</span></p><p><b>type</b>: Allergy</p><p><b>category</b>: Medication</p><p><b>criticality</b>: High Risk</p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 293637006}\">Allergy to contrast media</span></p><p><b>patient</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>onset</b>: 2018-05-20</p><p><b>recordedDate</b>: 2025-01-15</p><p><b>recorder</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p><p><b>asserter</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><blockquote><p><b>reaction</b></p><p><b>substance</b>: <span title=\"Codes:{http://snomed.info/sct 293637006}\">Allergy to contrast media</span></p><p><b>manifestation</b>: <span title=\"Codes:{http://snomed.info/sct 271807003}\">Eruption</span>, <span title=\"Codes:{http://snomed.info/sct 418363000}\">Itching of skin</span>, <span title=\"Codes:{http://snomed.info/sct 23924001}\">Tight chest</span></p><p><b>severity</b>: Moderate</p><p><b>note</b>: </p><blockquote><div><p>Hautausschlag mit Juckreiz und leichte Atembeschwerden. Behandlung mit Antihistaminika und Kortison erfolgreich.</p>\n</div></blockquote></blockquote></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/allergyintolerance-verification",
          "code" : "confirmed"
        }]
      },
      "type" : "allergy",
      "category" : ["medication"],
      "criticality" : "high",
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "293637006"
        }]
      },
      "patient" : {
        "reference" : "Patient/EX-Patient"
      },
      "onsetDateTime" : "2018-05-20",
      "recordedDate" : "2025-01-15",
      "recorder" : {
        "reference" : "Practitioner/EX-Practitioner"
      },
      "asserter" : {
        "reference" : "Patient/EX-Patient"
      },
      "reaction" : [{
        "substance" : {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "293637006"
          }]
        },
        "manifestation" : [{
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "271807003"
          }]
        },
        {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "418363000"
          }]
        },
        {
          "coding" : [{
            "system" : "http://snomed.info/sct",
            "code" : "23924001"
          }]
        }],
        "severity" : "moderate",
        "note" : [{
          "text" : "Hautausschlag mit Juckreiz und leichte Atembeschwerden. Behandlung mit Antihistaminika und Kortison erfolgreich."
        }]
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Flag/EX-RiskToHealthcarePersonnel",
    "resource" : {
      "resourceType" : "Flag",
      "id" : "EX-RiskToHealthcarePersonnel",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-flag-risk-to-healthcare-personnel"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Flag_EX-RiskToHealthcarePersonnel\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Flag EX-RiskToHealthcarePersonnel</b></p><a name=\"EX-RiskToHealthcarePersonnel\"> </a><a name=\"hcEX-RiskToHealthcarePersonnel\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-flag-risk-to-healthcare-personnel.html\">CH Emergency Record Risk to Healthcare Personnel</a></p></div><p><b>status</b>: Active</p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/flag-category safety}\">Safety</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 66071002}\">Type B viral hepatitis</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p></div>"
      },
      "status" : "active",
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/flag-category",
          "code" : "safety",
          "display" : "Safety"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "66071002"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Condition/EX-Condition",
    "resource" : {
      "resourceType" : "Condition",
      "id" : "EX-Condition",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Condition_EX-Condition\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Condition EX-Condition</b></p><a name=\"EX-Condition\"> </a><a name=\"hcEX-Condition\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html\">CH IPS Condition</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-ver-status confirmed}\">Confirmed</span></p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-category problem-list-item}\">Problem List Item</span></p><p><b>severity</b>: <span title=\"Codes:{http://snomed.info/sct 24484000}\">Severe</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 44054006}\">Type 2 diabetes mellitus</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>onset</b>: 2010-04-15</p><p><b>recordedDate</b>: 2010-04-15</p><p><b>recorder</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p><p><b>asserter</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
          "code" : "confirmed"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
          "code" : "problem-list-item",
          "display" : "Problem List Item"
        }]
      }],
      "severity" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "24484000"
        }]
      },
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "44054006"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "onsetDateTime" : "2010-04-15",
      "recordedDate" : "2010-04-15",
      "recorder" : {
        "reference" : "Practitioner/EX-Practitioner"
      },
      "asserter" : {
        "reference" : "Practitioner/EX-Practitioner"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/DocumentReference/EX-AdvanceDirective",
    "resource" : {
      "resourceType" : "DocumentReference",
      "id" : "EX-AdvanceDirective",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference-advance-directive"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"DocumentReference_EX-AdvanceDirective\"> </a><p class=\"res-header-id\"><b>Generated Narrative: DocumentReference EX-AdvanceDirective</b></p><a name=\"EX-AdvanceDirective\"> </a><a name=\"hcEX-AdvanceDirective\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-documentreference-advance-directive.html\">CH Emergency Record Advance Directive DocumentReference</a></p></div><p><b>status</b>: Current</p><p><b>type</b>: <span title=\"Codes:{http://loinc.org 75320-2}\">Advance directive</span></p><p><b>category</b>: <span title=\"Codes:{http://snomed.info/sct 371538006}\">Advance directive report</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>date</b>: 2024-01-15 14:30:00+0100</p><p><b>description</b>: Patientenverfügung im Schlafzimmer</p><blockquote><p><b>content</b></p><h3>Attachments</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>ContentType</b></td><td><b>Url</b></td></tr><tr><td style=\"display: none\">*</td><td>application/pdf</td><td><a href=\"https://example.org/documents/EX-AdvanceDirective.pdf\">https://example.org/documents/EX-AdvanceDirective.pdf</a></td></tr></table></blockquote></div>"
      },
      "status" : "current",
      "type" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "75320-2"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "371538006"
        }]
      }],
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "date" : "2024-01-15T14:30:00+01:00",
      "description" : "Patientenverfügung im Schlafzimmer",
      "content" : [{
        "attachment" : {
          "contentType" : "application/pdf",
          "url" : "https://example.org/documents/EX-AdvanceDirective.pdf"
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Consent/EX-Consent-Resuscitation",
    "resource" : {
      "resourceType" : "Consent",
      "id" : "EX-Consent-Resuscitation",
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Consent_EX-Consent-Resuscitation\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Consent EX-Consent-Resuscitation</b></p><a name=\"EX-Consent-Resuscitation\"> </a><a name=\"hcEX-Consent-Resuscitation\"> </a><h2>Participants</h2><table class=\"grid\"><tr><td><b>Role</b></td><td><b>Details</b></td></tr><tr><td title=\"Who the consent applies to\">Patient</td><td><a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></td></tr><tr><td title=\"Who is agreeing to the policy and rules\">Party</td><td><a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></td></tr></table><p>This consent is made under the policy <a href=\"https://www.fedlex.admin.ch/eli/cc/24/233_245_233/de#art_370\">https://www.fedlex.admin.ch/eli/cc/24/233_245_233/de#art_370</a> .</p><table border=\"1\" cellpadding=\"0\" cellspacing=\"0\" class=\"xhtTableBorder1\"><tr class=\"xhtRowBorder2\"><th scope=\"col\" style=\"\" class=\"hierarchy xhtCellBorder1\"><a href=\"https://hl7.org/fhir/R4/formats.html#table\" title=\"Applicable Rule\">Rule</a></th><th scope=\"col\" style=\"\" class=\"hierarchy xhtCellBorder1\"><a href=\"https://hl7.org/fhir/R4/formats.html#table\" title=\"Applicable Data\">What</a><span style=\"float: right\"><a href=\"https://hl7.org/fhir/R4/formats.html#table\" title=\"Legend for this format\"><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAB3RJTUUH3goXBCwdPqAP0wAAAldJREFUOMuNk0tIlFEYhp9z/vE2jHkhxXA0zJCMitrUQlq4lnSltEqCFhFG2MJFhIvIFpkEWaTQqjaWZRkp0g26URZkTpbaaOJkDqk10szoODP//7XIMUe0elcfnPd9zsfLOYplGrpRwZaqTtw3K7PtGem7Q6FoidbGgqHVy/HRb669R+56zx7eRV1L31JGxYbBtjKK93cxeqfyQHbehkZbUkK20goELEuIzEd+dHS+qz/Y8PTSif0FnGkbiwcAjHaU1+QWOptFiyCLp/LnKptpqIuXHx6rbR26kJcBX3yLgBfnd7CxwJmflpP2wUg0HIAoUUpZBmKzELGWcN8nAr6Gpu7tLU/CkwAaoKTWRSQyt89Q8w6J+oVQkKnBoblH7V0PPvUOvDYXfopE/SJmALsxnVm6LbkotrUtNowMeIrVrBcBpaMmdS0j9df7abpSuy7HWehwJdt1lhVwi/J58U5beXGAF6c3UXLycw1wdFklArBn87xdh0ZsZtArghBdAA3+OEDVubG4UEzP6x1FOWneHh2VDAHBAt80IbdXDcesNoCvs3E5AFyNSU5nbrDPZpcUEQQTFZiEVx+51fxMhhyJEAgvlriadIJZZksRuwBYMOPBbO3hePVVqgEJhFeUuFLhIPkRP6BQLIBrmMenujm/3g4zc398awIe90Zb5A1vREALqneMcYgP/xVQWlG+Ncu5vgwwlaUNx+3799rfe96u9K0JSDXcOzOTJg4B6IgmXfsygc7/Bvg9g9E58/cDVmGIBOP/zT8Bz1zqWqpbXIsd0O9hajXfL6u4BaOS6SeWAAAAAElFTkSuQmCC\" alt=\"doco\" style=\"background-color: inherit\"/></a></span></th></tr><tr class=\"xhtRowBorder1 xhtRowEven\"><td style=\"background-image: url(tbl_bck1.png)\" class=\"hierarchy xhtCellBorder1 xhtCellNoWrap\"><img src=\"tbl_spacer.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"icon_extension.png\" alt=\"\" style=\"background-color: white; background-color: inherit\" title=\"Consent Provision\" class=\"hierarchy\"/> permit</td><td style=\"\" class=\"hierarchy xhtCellBorder1\"></td></tr>\r\n<tr class=\"xhtRowBorder1 xhtRowOdd\"><td style=\"background-image: url(tbl_bck01.png)\" class=\"hierarchy xhtCellBorder1 xhtCellNoWrap\"><img src=\"tbl_spacer.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"tbl_vjoin_end.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"icon_extension.png\" alt=\"\" style=\"background-color: #F7F7F7; background-color: inherit\" title=\"Consent Provision\" class=\"hierarchy\"/> <span style=\"position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0\" class=\"sr-only\">permit / </span>permit</td><td style=\"\" class=\"hierarchy xhtCellBorder1\"></td></tr>\r\n<tr class=\"xhtRowBorder1 xhtRowEven\"><td style=\"background-image: url(tbl_bck000.png)\" class=\"hierarchy xhtCellBorder1 xhtCellNoWrap\"><img src=\"tbl_spacer.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"tbl_blank.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"tbl_vjoin_end.png\" alt=\"\" style=\"background-color: inherit\" class=\"hierarchy\"/><img src=\"icon_extension.png\" alt=\"\" style=\"background-color: white; background-color: inherit\" title=\"Consent Provision\" class=\"hierarchy\"/> <span style=\"position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0\" class=\"sr-only\">permit / permit / </span>permit</td><td style=\"\" class=\"hierarchy xhtCellBorder1\"><ul><li>Code: <span title=\"Codes:{http://snomed.info/sct 89666000}\">Cardiopulmonary resuscitation</span></li></ul></td></tr>\r\n<tr><td colspan=\"2\" class=\"hierarchy\"><br/><a href=\"https://hl7.org/fhir/R4/formats.html#table\" title=\"Legend for this format\"><img src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAABAAAAAQCAYAAAAf8/9hAAAABmJLR0QA/wD/AP+gvaeTAAAACXBIWXMAAAsTAAALEwEAmpwYAAAAB3RJTUUH3goXBCwdPqAP0wAAAldJREFUOMuNk0tIlFEYhp9z/vE2jHkhxXA0zJCMitrUQlq4lnSltEqCFhFG2MJFhIvIFpkEWaTQqjaWZRkp0g26URZkTpbaaOJkDqk10szoODP//7XIMUe0elcfnPd9zsfLOYplGrpRwZaqTtw3K7PtGem7Q6FoidbGgqHVy/HRb669R+56zx7eRV1L31JGxYbBtjKK93cxeqfyQHbehkZbUkK20goELEuIzEd+dHS+qz/Y8PTSif0FnGkbiwcAjHaU1+QWOptFiyCLp/LnKptpqIuXHx6rbR26kJcBX3yLgBfnd7CxwJmflpP2wUg0HIAoUUpZBmKzELGWcN8nAr6Gpu7tLU/CkwAaoKTWRSQyt89Q8w6J+oVQkKnBoblH7V0PPvUOvDYXfopE/SJmALsxnVm6LbkotrUtNowMeIrVrBcBpaMmdS0j9df7abpSuy7HWehwJdt1lhVwi/J58U5beXGAF6c3UXLycw1wdFklArBn87xdh0ZsZtArghBdAA3+OEDVubG4UEzP6x1FOWneHh2VDAHBAt80IbdXDcesNoCvs3E5AFyNSU5nbrDPZpcUEQQTFZiEVx+51fxMhhyJEAgvlriadIJZZksRuwBYMOPBbO3hePVVqgEJhFeUuFLhIPkRP6BQLIBrmMenujm/3g4zc398awIe90Zb5A1vREALqneMcYgP/xVQWlG+Ncu5vgwwlaUNx+3799rfe96u9K0JSDXcOzOTJg4B6IgmXfsygc7/Bvg9g9E58/cDVmGIBOP/zT8Bz1zqWqpbXIsd0O9hajXfL6u4BaOS6SeWAAAAAElFTkSuQmCC\" alt=\"doco\" style=\"background-color: inherit\"/> Documentation for this format</a></td></tr></table></div>"
      },
      "status" : "active",
      "scope" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/consentscope",
          "code" : "adr",
          "display" : "Advanced Care Directive"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/consentcategorycodes",
          "code" : "acd",
          "display" : "Advance Directive"
        }]
      }],
      "patient" : {
        "reference" : "Patient/EX-Patient"
      },
      "dateTime" : "2024-01-15T14:30:00+01:00",
      "performer" : [{
        "reference" : "Patient/EX-Patient"
      }],
      "sourceReference" : {
        "reference" : "DocumentReference/EX-AdvanceDirective"
      },
      "policy" : [{
        "uri" : "https://www.fedlex.admin.ch/eli/cc/24/233_245_233/de#art_370"
      }],
      "provision" : {
        "provision" : [{
          "type" : "permit",
          "code" : [{
            "coding" : [{
              "system" : "http://snomed.info/sct",
              "code" : "89666000"
            }]
          }]
        }]
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/DocumentReference/EX-DocumentReferences",
    "resource" : {
      "resourceType" : "DocumentReference",
      "id" : "EX-DocumentReferences",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-documentreference"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"DocumentReference_EX-DocumentReferences\"> </a><p class=\"res-header-id\"><b>Generated Narrative: DocumentReference EX-DocumentReferences</b></p><a name=\"EX-DocumentReferences\"> </a><a name=\"hcEX-DocumentReferences\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-documentreference.html\">CH Emergency Record DocumentReference</a></p></div><p><b>status</b>: Current</p><p><b>type</b>: <span title=\"Codes:{http://snomed.info/sct 772790007}\">Organ donor card</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>date</b>: 2025-07-15 14:30:00+0200</p><p><b>author</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>description</b>: Organspendeausweis ist im Portemonnaie</p><blockquote><p><b>content</b></p><h3>Attachments</h3><table class=\"grid\"><tr><td style=\"display: none\">-</td><td><b>ContentType</b></td></tr><tr><td style=\"display: none\">*</td><td>application/pdf</td></tr></table></blockquote></div>"
      },
      "status" : "current",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "772790007"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "date" : "2025-07-15T14:30:00+02:00",
      "author" : [{
        "reference" : "Patient/EX-Patient"
      }],
      "description" : "Organspendeausweis ist im Portemonnaie",
      "content" : [{
        "attachment" : {
          "contentType" : "application/pdf"
        }
      }]
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Device/EX-MedicalDevice",
    "resource" : {
      "resourceType" : "Device",
      "id" : "EX-MedicalDevice",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-device"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Device_EX-MedicalDevice\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Device EX-MedicalDevice</b></p><a name=\"EX-MedicalDevice\"> </a><a name=\"hcEX-MedicalDevice\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-device.html\">CH Emergency Record Device</a></p></div><p><b>status</b>: Active</p><p><b>type</b>: <span title=\"Codes:{http://snomed.info/sct 14106009}\">Cardiac pacemaker</span></p><p><b>patient</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p></div>"
      },
      "status" : "active",
      "type" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "14106009"
        }]
      },
      "patient" : {
        "reference" : "Patient/EX-Patient"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/DeviceUseStatement/EX-DeviceUseStatement",
    "resource" : {
      "resourceType" : "DeviceUseStatement",
      "id" : "EX-DeviceUseStatement",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-emr/StructureDefinition/ch-emr-deviceusestatement"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"DeviceUseStatement_EX-DeviceUseStatement\"> </a><p class=\"res-header-id\"><b>Generated Narrative: DeviceUseStatement EX-DeviceUseStatement</b></p><a name=\"EX-DeviceUseStatement\"> </a><a name=\"hcEX-DeviceUseStatement\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"StructureDefinition-ch-emr-deviceusestatement.html\">CH Emergency Record Device Use Statement</a></p></div><p><b>status</b>: Active</p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>timing</b>: 2023-01-15</p><p><b>recordedOn</b>: 2023-01-15</p><p><b>device</b>: <a href=\"Device-EX-MedicalDevice.html\">Device: status = active; type = Cardiac pacemaker</a></p><p><b>bodySite</b>: <span title=\"Codes:{http://snomed.info/sct 1290343009}\">Structure of left half of anterior chest wall</span></p></div>"
      },
      "status" : "active",
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "timingDateTime" : "2023-01-15",
      "recordedOn" : "2023-01-15",
      "device" : {
        "reference" : "Device/EX-MedicalDevice"
      },
      "bodySite" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "1290343009",
          "display" : "Structure of left half of anterior chest wall"
        }]
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Observation/EX-Pregnancy",
    "resource" : {
      "resourceType" : "Observation",
      "id" : "EX-Pregnancy",
      "meta" : {
        "profile" : ["http://hl7.org/fhir/uv/ips/StructureDefinition/Observation-pregnancy-status-uv-ips|2.0.1"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Observation_EX-Pregnancy\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Observation EX-Pregnancy</b></p><a name=\"EX-Pregnancy\"> </a><a name=\"hcEX-Pregnancy\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://hl7.org/fhir/uv/ips/2.0.1/StructureDefinition-Observation-pregnancy-status-uv-ips.html\">Observation Pregnancy - Status (IPS)</a> version: 2.0.1</p></div><p><b>status</b>: Final</p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/observation-category social-history}\">Social History</span></p><p><b>code</b>: <span title=\"Codes:{http://loinc.org 82810-3}\">Pregnancy status</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>effective</b>: 2025-09-10 10:00:00+0200</p><p><b>performer</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p><p><b>value</b>: <span title=\"Codes:{http://snomed.info/sct 77386006}\">Pregnant</span></p></div>"
      },
      "status" : "final",
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/observation-category",
          "code" : "social-history"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://loinc.org",
          "code" : "82810-3"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "effectiveDateTime" : "2025-09-10T10:00:00+02:00",
      "performer" : [{
        "reference" : "Practitioner/EX-Practitioner"
      }],
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "77386006",
          "display" : "Pregnant"
        }]
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Condition/EX-Condition-CognitiveDisability",
    "resource" : {
      "resourceType" : "Condition",
      "id" : "EX-Condition-CognitiveDisability",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Condition_EX-Condition-CognitiveDisability\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Condition EX-Condition-CognitiveDisability</b></p><a name=\"EX-Condition-CognitiveDisability\"> </a><a name=\"hcEX-Condition-CognitiveDisability\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html\">CH IPS Condition</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-ver-status confirmed}\">Confirmed</span></p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-category problem-list-item}\">Problem List Item</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 52448006}\">Dementia</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>onset</b>: 2025-10-08</p><p><b>recorder</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
          "code" : "confirmed"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
          "code" : "problem-list-item",
          "display" : "Problem List Item"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "52448006"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "onsetDateTime" : "2025-10-08",
      "recorder" : {
        "reference" : "Practitioner/EX-Practitioner"
      }
    }
  },
  {
    "fullUrl" : "http://fhir.ch/ig/emr/Condition/EX-Condition-PhysicalDisability",
    "resource" : {
      "resourceType" : "Condition",
      "id" : "EX-Condition-PhysicalDisability",
      "meta" : {
        "profile" : ["http://fhir.ch/ig/ch-ips/StructureDefinition/ch-ips-condition"]
      },
      "text" : {
        "status" : "generated",
        "div" : "<div xmlns=\"http://www.w3.org/1999/xhtml\"><a name=\"Condition_EX-Condition-PhysicalDisability\"> </a><p class=\"res-header-id\"><b>Generated Narrative: Condition EX-Condition-PhysicalDisability</b></p><a name=\"EX-Condition-PhysicalDisability\"> </a><a name=\"hcEX-Condition-PhysicalDisability\"> </a><div style=\"display: inline-block; background-color: #fbffeb; padding: 6px; margin: 4px; border: 1px solid #8da1b4; border-radius: 5px; line-height: 60%\"><p style=\"margin-bottom: 0px\"/><p style=\"margin-bottom: 0px\">Profile: <a href=\"http://fhir.ch/ig/ch-ips/2.0.1/StructureDefinition-ch-ips-condition.html\">CH IPS Condition</a></p></div><p><b>clinicalStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-clinical active}\">Active</span></p><p><b>verificationStatus</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-ver-status confirmed}\">Confirmed</span></p><p><b>category</b>: <span title=\"Codes:{http://terminology.hl7.org/CodeSystem/condition-category problem-list-item}\">Problem List Item</span></p><p><b>code</b>: <span title=\"Codes:{http://snomed.info/sct 228158008}\">Walking disability</span></p><p><b>subject</b>: <a href=\"Patient-EX-Patient.html\">Anna Schmidt  Female, DoB: 1992-03-15 ( urn:oid:2.16.756.5.30.1.123.100.1.1.1#InsuranceCardNumber#80756015090002647590)</a></p><p><b>onset</b>: 2025-10-08</p><p><b>recorder</b>: <a href=\"Practitioner-EX-Practitioner.html\">Sarah Huber (official) (urn:oid:2.51.1.3#GLN#7601007922000)</a></p></div>"
      },
      "clinicalStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-clinical",
          "code" : "active"
        }]
      },
      "verificationStatus" : {
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-ver-status",
          "code" : "confirmed"
        }]
      },
      "category" : [{
        "coding" : [{
          "system" : "http://terminology.hl7.org/CodeSystem/condition-category",
          "code" : "problem-list-item",
          "display" : "Problem List Item"
        }]
      }],
      "code" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "228158008"
        }]
      },
      "subject" : {
        "reference" : "Patient/EX-Patient"
      },
      "onsetDateTime" : "2025-10-08",
      "recorder" : {
        "reference" : "Practitioner/EX-Practitioner"
      }
    }
  }]
}

```
