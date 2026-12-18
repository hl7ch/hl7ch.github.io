# Example Encounter - CH EMS (R4) v2.0.1

## Example Encounter: Example Encounter



## Resource Content

```json
{
  "resourceType" : "Encounter",
  "id" : "EncounterExample",
  "extension" : [{
    "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-valuablespatient",
    "valueCodeableConcept" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "1000126",
        "display" : "Wedding ring"
      }],
      "text" : "Ehering"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-valuablespatient",
    "valueCodeableConcept" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "1000131",
        "display" : "Billfold"
      }],
      "text" : "Brieftasche"
    }
  },
  {
    "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-emergencydoctorsystem",
    "valueCodeableConcept" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "1000005",
        "display" : "Pickup by EMS"
      }],
      "text" : "Abholung durch Rettungsdienst"
    }
  },
  {
    "extension" : [{
      "url" : "offender",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
          "code" : "1000080",
          "display" : "Person, unknown"
        }],
        "text" : "Drittperson unbekannt"
      }
    },
    {
      "url" : "form",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
          "code" : "1000043",
          "display" : "Contumeliousness"
        }],
        "text" : "Beschimpfung"
      }
    },
    {
      "url" : "result",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "260413007",
          "display" : "None (qualifier value)"
        }],
        "text" : "keine"
      }
    }],
    "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-violence"
  }],
  "identifier" : [{
    "type" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "MN",
        "display" : "Mission number"
      }],
      "text" : "Dispositionsnummer"
    },
    "system" : "http://example.com",
    "value" : "D89898989",
    "assigner" : {
      "identifier" : {
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601002156370"
      },
      "display" : "SNZ"
    }
  },
  {
    "type" : {
      "coding" : [{
        "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
        "code" : "IN",
        "display" : "Incident number"
      }],
      "text" : "Einsatznummer"
    },
    "value" : "S89898989",
    "assigner" : {
      "identifier" : {
        "system" : "urn:oid:2.51.1.3",
        "value" : "7601002156370"
      },
      "display" : "SNZ"
    }
  }],
  "status" : "finished",
  "class" : {
    "system" : "http://terminology.hl7.org/CodeSystem/v3-ActCode",
    "code" : "EMER",
    "display" : "emergency"
  },
  "serviceType" : {
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000001",
      "display" : "Primary mission"
    }],
    "text" : "Primäreinsatz"
  },
  "priority" : {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-urgencyadequate",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
          "code" : "1000135",
          "display" : "No, siren not necessary"
        }],
        "text" : "Nein, Sondersignal nicht notwendig"
      }
    }],
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000007",
      "display" : "With siren"
    }],
    "text" : "Mit Sondersignal"
  },
  "subject" : {
    "reference" : "Patient/PatientExample"
  },
  "basedOn" : [{
    "reference" : "ServiceRequest/1-AufbietendeOrganisation"
  }],
  "participant" : [{
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-teamrole",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "133932002",
          "display" : "Caregiver (person)"
        }],
        "text" : "Betreuer"
      }
    }],
    "individual" : {
      "reference" : "Practitioner/1-TeamMemberPetraMuster"
    }
  },
  {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-teamrole",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "133932002",
          "display" : "Caregiver (person)"
        }],
        "text" : "Betreuer"
      }
    }],
    "individual" : {
      "reference" : "Practitioner/1-TeamMemberHansTransportsanitaeter"
    }
  },
  {
    "extension" : [{
      "url" : "http://fhir.ch/ig/ch-ems/StructureDefinition/ch-ems-ext-teamrole",
      "valueCodeableConcept" : {
        "coding" : [{
          "system" : "http://snomed.info/sct",
          "code" : "309343006",
          "display" : "Physician (occupation)"
        }],
        "text" : "Ärztin / Arzt"
      }
    }],
    "individual" : {
      "reference" : "Practitioner/1-TeamMemberPierreUrgentiste"
    }
  }],
  "period" : {
    "start" : "2016-12-10"
  },
  "reasonCode" : [{
    "coding" : [{
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "code" : "1000110",
      "display" : "Emergency mission"
    }],
    "text" : "Notfall-Einsatz"
  }],
  "hospitalization" : {
    "destination" : {
      "reference" : "Location/1-Zielort"
    }
  },
  "location" : [{
    "location" : {
      "reference" : "Location/1-Einsatzort"
    }
  }]
}

```
