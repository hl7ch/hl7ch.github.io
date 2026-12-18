# IVR Codes - CH EMS (R4) v2.0.1

## CodeSystem: IVR Codes 

This Code system is referenced in the definition of the following value sets:

* [IVR Infection Transport Precaution Personnel](ValueSet-IVR-VS-InfectPersPrecaution.md)
* [IVR NACA](ValueSet-IVR-VS-NACA.md)
* [IVR Recovery Aid](ValueSet-IVR-VS-actRecovAid.md)
* [IVR Owner](ValueSet-IVR-VS-actRespiOwner.md)
* [IVR Transport Bedding](ValueSet-IVR-VS-bedding.md)
* [IVR Body Region](ValueSet-IVR-VS-bodyRegion.md)
* [IVR Cold Exposure](ValueSet-IVR-VS-coldExposure.md)
* [IVR Diagnosis](ValueSet-IVR-VS-diagnosis.md)
* [IVR Emergency Doctor System](ValueSet-IVR-VS-emergDoctSystem.md)
* [IVR Event](ValueSet-IVR-VS-event.md)
* [IVR Formation](ValueSet-IVR-VS-formation.md)
* [IVR GCS Eye Opening](ValueSet-IVR-VS-gcs-augenoeffnung.md)
* [IVR GCS Motoric Response](ValueSet-IVR-VS-gcsMotoric.md)
* [IVR GCS Verbal Response](ValueSet-IVR-VS-gcsVerbal.md)
* [IVR Heat Exposure](ValueSet-IVR-VS-heatExposure.md)
* [IVR Identification Medium](ValueSet-IVR-VS-idMedium.md)
* [IVR Identification Source](ValueSet-IVR-VS-idSource.md)
* [IVR Intensity](ValueSet-IVR-VS-intensity.md)
* [IVR Location Type](ValueSet-IVR-VS-locationType.md)
* [IVR Mission Time Role](ValueSet-IVR-VS-missionTimeRole.md)
* [IVR Mission Type](ValueSet-IVR-VS-missionType.md)
* [IVR Offender](ValueSet-IVR-VS-offender.md)
* [IVR Person Role](ValueSet-IVR-VS-personRole.md)
* [IVR Pretreatment](ValueSet-IVR-VS-preTreatment.md)
* [IVR Pulse Method](ValueSet-IVR-VS-pulseMethod.md)
* [IVR Respiration Observation](ValueSet-IVR-VS-respirationObservation.md)
* [IVR Symptom](ValueSet-IVR-VS-symptom.md)
* [IVR Team Role](ValueSet-IVR-VS-teamRole.md)
* [IVR Transport Unit Disinfection](ValueSet-IVR-VS-transDisinfection.md)
* [IVR Transport Reason](ValueSet-IVR-VS-transReason.md)
* [IVR Urgency](ValueSet-IVR-VS-urgency.md)
* [IVR Urgency Adequate](ValueSet-IVR-VS-urgency-adequate.md)
* [IVR Valuables Type](ValueSet-IVR-VS-valType.md)
* [IVR Vigilanz (AVPU)](ValueSet-IVR-VS-vigilanzAvpu.md)
* [IVR Violence Form](ValueSet-IVR-VS-violenceForm.md)
* [IVR Violence Result](ValueSet-IVR-VS-violenceResult.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "IVR",
  "url" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
  "version" : "2.0.1",
  "name" : "IVRCodeSystem",
  "title" : "IVR Codes",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T05:46:58+00:00",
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
  "description" : "Code system containing concepts defined by IVR.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "caseSensitive" : true,
  "content" : "complete",
  "count" : 203,
  "concept" : [{
    "code" : "0",
    "display" : "Keine Verletzung oder Erkrankung",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Keine Verletzung oder Erkrankung"
    },
    {
      "language" : "fr-CH",
      "value" : "aucune blessure ou maladie"
    },
    {
      "language" : "it-CH",
      "value" : "nessuna lesione o malattia"
    }]
  },
  {
    "code" : "1000001",
    "display" : "Primary mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Primäreinsatz"
    },
    {
      "language" : "fr-CH",
      "value" : "mission primaire"
    },
    {
      "language" : "it-CH",
      "value" : "intervento primario"
    }]
  },
  {
    "code" : "1000002",
    "display" : "Secondary mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sekundäreinsatz"
    },
    {
      "language" : "fr-CH",
      "value" : "mission secondaire"
    },
    {
      "language" : "it-CH",
      "value" : "intervento secondario"
    }]
  },
  {
    "code" : "1000003",
    "display" : "Stand-by mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bereitschaftsdienst"
    },
    {
      "language" : "fr-CH",
      "value" : "service de garde"
    },
    {
      "language" : "it-CH",
      "value" : "guardia medica"
    }]
  },
  {
    "code" : "1000004",
    "display" : "Residential EMS",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stationärer Rettungsdienst"
    },
    {
      "language" : "fr-CH",
      "value" : "service de sauvetage fixe"
    },
    {
      "language" : "it-CH",
      "value" : "servizio di salvataggio ospedaliero"
    }]
  },
  {
    "code" : "1000005",
    "display" : "Pickup by EMS",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Abholung durch Rettungsdienst"
    },
    {
      "language" : "fr-CH",
      "value" : "prise en charge par le service de sauvetage"
    },
    {
      "language" : "it-CH",
      "value" : "trasporto con servizio di salvataggio"
    }]
  },
  {
    "code" : "1000006",
    "display" : "Rendezvous",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rendezvous"
    },
    {
      "language" : "fr-CH",
      "value" : "rendez-vous"
    },
    {
      "language" : "it-CH",
      "value" : "rendez-vous"
    }]
  },
  {
    "code" : "1000007",
    "display" : "With siren",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Mit Sondersignal"
    },
    {
      "language" : "fr-CH",
      "value" : "avec sirène"
    },
    {
      "language" : "it-CH",
      "value" : "con segnali prioritari"
    }]
  },
  {
    "code" : "1000008",
    "display" : "Without siren",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ohne Sondersignal"
    },
    {
      "language" : "fr-CH",
      "value" : "sans sirène"
    },
    {
      "language" : "it-CH",
      "value" : "senza segnali prioritari"
    }]
  },
  {
    "code" : "1000010",
    "display" : "Paramedic-on-training",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungssanitäter/in in Ausbildung"
    },
    {
      "language" : "fr-CH",
      "value" : "étudiant/e ambulancier/ère"
    },
    {
      "language" : "it-CH",
      "value" : "soccorritore in formazione"
    }]
  },
  {
    "code" : "1000011",
    "display" : "Ambulanceman-on-training",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Transportsanitäter/in in Ausbildung"
    },
    {
      "language" : "fr-CH",
      "value" : "technicien ambulancier en formation"
    },
    {
      "language" : "it-CH",
      "value" : "soccorritore ausiliario d'ambulanza in formazione"
    }]
  },
  {
    "code" : "1000013",
    "display" : "Driver",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fahrer"
    },
    {
      "language" : "fr-CH",
      "value" : "chauffeur"
    },
    {
      "language" : "it-CH",
      "value" : "autista"
    }]
  },
  {
    "code" : "1000014",
    "display" : "Trainee",
    "designation" : [{
      "language" : "de-CH",
      "value" : "In Ausbildung"
    },
    {
      "language" : "fr-CH",
      "value" : "en formation"
    },
    {
      "language" : "it-CH",
      "value" : "in formazione"
    }]
  },
  {
    "code" : "1000016",
    "display" : "Attending doctor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Betreuender Arzt"
    },
    {
      "language" : "fr-CH",
      "value" : "médecin responsable"
    },
    {
      "language" : "it-CH",
      "value" : "medico responsabile"
    }]
  },
  {
    "code" : "1000020",
    "display" : "Apprentice",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Praktikant"
    },
    {
      "language" : "fr-CH",
      "value" : "stagiaire"
    },
    {
      "language" : "it-CH",
      "value" : "stagista"
    }]
  },
  {
    "code" : "1000021",
    "display" : "Security force",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sicherheitsbegleitung"
    },
    {
      "language" : "fr-CH",
      "value" : "service sécurité"
    },
    {
      "language" : "it-CH",
      "value" : "accompagnamento protettivo"
    }]
  },
  {
    "code" : "1000022",
    "display" : "Witness",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Zeuge / Zeugin"
    },
    {
      "language" : "fr-CH",
      "value" : "témoin"
    },
    {
      "language" : "it-CH",
      "value" : "testimone"
    }]
  },
  {
    "code" : "1000033",
    "display" : "Alarm",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Alarmierungszeit"
    },
    {
      "language" : "fr-CH",
      "value" : "heure d'alarme"
    },
    {
      "language" : "it-CH",
      "value" : "orario dell'allarme"
    }]
  },
  {
    "code" : "1000034",
    "display" : "Disposition",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Dispositionszeit"
    },
    {
      "language" : "fr-CH",
      "value" : "traitement de la centrale d’appels"
    },
    {
      "language" : "it-CH",
      "value" : "tempo di elaborazione telefonata 144"
    }]
  },
  {
    "code" : "1000035",
    "display" : "Rollout",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ausrückzeit"
    },
    {
      "language" : "fr-CH",
      "value" : "parti"
    },
    {
      "language" : "it-CH",
      "value" : "partenza per il luogo"
    }]
  },
  {
    "code" : "1000036",
    "display" : "Arrival on scene",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ankunftszeit am Einsatzort"
    },
    {
      "language" : "fr-CH",
      "value" : "arrivée sur le site"
    },
    {
      "language" : "it-CH",
      "value" : "arrivo sul luogo"
    }]
  },
  {
    "code" : "1000037",
    "display" : "Arrival patient",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ankunftszeit beim Patienten"
    },
    {
      "language" : "fr-CH",
      "value" : "arrivée auprès du patient"
    },
    {
      "language" : "it-CH",
      "value" : "accesso al paziente"
    }]
  },
  {
    "code" : "1000038",
    "display" : "Departure from scene",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Abfahrtszeit vom Einsatzort"
    },
    {
      "language" : "fr-CH",
      "value" : "départ du site"
    },
    {
      "language" : "it-CH",
      "value" : "partenza dal luogo"
    }]
  },
  {
    "code" : "1000039",
    "display" : "Arrival at target",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ankunftszeit am Zielort"
    },
    {
      "language" : "fr-CH",
      "value" : "arrivée à destination"
    },
    {
      "language" : "it-CH",
      "value" : "arrivo a destinazione"
    }]
  },
  {
    "code" : "1000040",
    "display" : "Handover patient",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Übergabezeit"
    },
    {
      "language" : "fr-CH",
      "value" : "remise du patient"
    },
    {
      "language" : "it-CH",
      "value" : "consegna del paziente"
    }]
  },
  {
    "code" : "1000041",
    "display" : "Departure from target",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Abfahrtszeit vom Zielort"
    },
    {
      "language" : "fr-CH",
      "value" : "départ du lieu de destination"
    },
    {
      "language" : "it-CH",
      "value" : "partenza dal luogo di destinazione"
    }]
  },
  {
    "code" : "1000042",
    "display" : "Operational readiness",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Zeit Einsatzbereit"
    },
    {
      "language" : "fr-CH",
      "value" : "opérationnel"
    },
    {
      "language" : "it-CH",
      "value" : "prontezza"
    }]
  },
  {
    "code" : "1000043",
    "display" : "Contumeliousness",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beschimpfung"
    },
    {
      "language" : "fr-CH",
      "value" : "insulte"
    },
    {
      "language" : "it-CH",
      "value" : "insulto"
    }]
  },
  {
    "code" : "1000044",
    "display" : "Pelting with items",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bewerfen mit Gegenständen"
    },
    {
      "language" : "fr-CH",
      "value" : "lancer des objets"
    },
    {
      "language" : "it-CH",
      "value" : "lancio di oggetti"
    }]
  },
  {
    "code" : "1000045",
    "display" : "Unwanted touching",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unerwünschte Berührung"
    },
    {
      "language" : "fr-CH",
      "value" : "contact physique indésirable"
    },
    {
      "language" : "it-CH",
      "value" : "contatto fisico indesiderato"
    }]
  },
  {
    "code" : "1000046",
    "display" : "Hustling",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stossen / Anrempeln"
    },
    {
      "language" : "fr-CH",
      "value" : "bousculades"
    },
    {
      "language" : "it-CH",
      "value" : "spintoni"
    }]
  },
  {
    "code" : "1000049",
    "display" : "Slight corporal attack",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Leichter körperlicher Angriff"
    },
    {
      "language" : "fr-CH",
      "value" : "agression physique légère"
    },
    {
      "language" : "it-CH",
      "value" : "leggera aggressione fisica"
    }]
  },
  {
    "code" : "1000050",
    "display" : "Schwerer körperlicher Angriff",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schwerer körperlicher Angriff"
    },
    {
      "language" : "fr-CH",
      "value" : "agression physique grave"
    },
    {
      "language" : "it-CH",
      "value" : "severa aggressione fisica"
    }]
  },
  {
    "code" : "1000053",
    "display" : "Identity card",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Identitätskarte"
    },
    {
      "language" : "fr-CH",
      "value" : "carte d'identité"
    },
    {
      "language" : "it-CH",
      "value" : "carta d'identità"
    }]
  },
  {
    "code" : "1000054",
    "display" : "Unknown",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unbekannt"
    },
    {
      "language" : "fr-CH",
      "value" : "inconnu"
    },
    {
      "language" : "it-CH",
      "value" : "sconosciuto"
    }]
  },
  {
    "code" : "1000055",
    "display" : "Not asked",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nicht erfragt"
    },
    {
      "language" : "fr-CH",
      "value" : "pas demandé"
    },
    {
      "language" : "it-CH",
      "value" : "non indagato"
    }]
  },
  {
    "code" : "1000057",
    "display" : "See attachment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Siehe Beilage"
    },
    {
      "language" : "fr-CH",
      "value" : "voir pièce jointe"
    },
    {
      "language" : "it-CH",
      "value" : "vedi allegato"
    }]
  },
  {
    "code" : "1000058",
    "display" : "No information",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Keine Angaben"
    },
    {
      "language" : "fr-CH",
      "value" : "aucune information"
    },
    {
      "language" : "it-CH",
      "value" : "nessuna informazione"
    }]
  },
  {
    "code" : "1000059",
    "display" : "Threat with weapon",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bedrohung mit Waffe"
    },
    {
      "language" : "fr-CH",
      "value" : "menace avec arme"
    },
    {
      "language" : "it-CH",
      "value" : "minaccia con arma"
    }]
  },
  {
    "code" : "1000060",
    "display" : "Violation by weapon",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verletzung mit Waffe"
    },
    {
      "language" : "fr-CH",
      "value" : "blessure par arme"
    },
    {
      "language" : "it-CH",
      "value" : "ferita con arma"
    }]
  },
  {
    "code" : "1000061",
    "display" : "Passport",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Pass"
    },
    {
      "language" : "fr-CH",
      "value" : "passeport"
    },
    {
      "language" : "it-CH",
      "value" : "passaporto"
    }]
  },
  {
    "code" : "1000062",
    "display" : "Health insurance card",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Krankenkassenkarte"
    },
    {
      "language" : "fr-CH",
      "value" : "carte d'assurance maladie"
    },
    {
      "language" : "it-CH",
      "value" : "tessera di assicurazione sanitaria"
    }]
  },
  {
    "code" : "1000063",
    "display" : "Driver license",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fahrausweis"
    },
    {
      "language" : "fr-CH",
      "value" : "permis de conduire"
    },
    {
      "language" : "it-CH",
      "value" : "patente di guida"
    }]
  },
  {
    "code" : "1000064",
    "display" : "Personal statement",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Persönliche Aussage"
    },
    {
      "language" : "fr-CH",
      "value" : "déclaration personnelle"
    },
    {
      "language" : "it-CH",
      "value" : "dichiarazione personale"
    }]
  },
  {
    "code" : "1000065",
    "display" : "Credit card",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Kreditkarte"
    },
    {
      "language" : "fr-CH",
      "value" : "carte de crédit"
    },
    {
      "language" : "it-CH",
      "value" : "carta di credito"
    }]
  },
  {
    "code" : "1000066",
    "display" : "Other identification piece",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Anderes Identifikationsmittel"
    },
    {
      "language" : "fr-CH",
      "value" : "autre pièce d'identification"
    },
    {
      "language" : "it-CH",
      "value" : "altro dispositivo di identificazione"
    }]
  },
  {
    "code" : "1000067",
    "display" : "Identification impossible",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Identifikation nicht möglich"
    },
    {
      "language" : "fr-CH",
      "value" : "identification impossible"
    },
    {
      "language" : "it-CH",
      "value" : "identificazione impossibile"
    }]
  },
  {
    "code" : "1000068",
    "display" : "Disinfection of hands by Virugard",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Händedesinfektion mit Virugard"
    },
    {
      "language" : "fr-CH",
      "value" : "désinfection des mains avec Virugard"
    },
    {
      "language" : "it-CH",
      "value" : "disinfezione delle mani con Virugard"
    }]
  },
  {
    "code" : "1000069",
    "display" : "Disinfection of hands by Sterilium",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Händedesinfektion mit Sterilium"
    },
    {
      "language" : "fr-CH",
      "value" : "désinfection des mains avec Sterilium"
    },
    {
      "language" : "it-CH",
      "value" : "disinfezione delle mani con Sterilium"
    }]
  },
  {
    "code" : "1000070",
    "display" : "Operation clothes",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Operationsmantel"
    },
    {
      "language" : "fr-CH",
      "value" : "vêtements chirurgicaux"
    },
    {
      "language" : "it-CH",
      "value" : "abiti chirurgici"
    }]
  },
  {
    "code" : "1000071",
    "display" : "Clothes change after mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Dienstkleiderwechsel nach Einsatzende"
    },
    {
      "language" : "fr-CH",
      "value" : "changement de vêtements après la fin de la mission"
    },
    {
      "language" : "it-CH",
      "value" : "cambio di vestiti dopo la fine della missione"
    }]
  },
  {
    "code" : "1000072",
    "display" : "Hazmat suit, ventilated",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vollschutzanzug, belüftet"
    },
    {
      "language" : "fr-CH",
      "value" : "combinaison de protection totale, ventilée"
    },
    {
      "language" : "it-CH",
      "value" : "tuta di protezione completa, ventilata"
    }]
  },
  {
    "code" : "1000073",
    "display" : "Other protective action",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Andere Schutzmassnahme"
    },
    {
      "language" : "fr-CH",
      "value" : "autres mesures de protection"
    },
    {
      "language" : "it-CH",
      "value" : "altre misure di sicurezza"
    }]
  },
  {
    "code" : "1000074",
    "display" : "Not tangible",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nicht fühlbar"
    },
    {
      "language" : "fr-CH",
      "value" : "non perceptible"
    },
    {
      "language" : "it-CH",
      "value" : "non percettibile"
    }]
  },
  {
    "code" : "1000075",
    "display" : "Stridor links",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stridor links"
    },
    {
      "language" : "fr-CH",
      "value" : "stridor à gauche"
    },
    {
      "language" : "it-CH",
      "value" : "stridore a sinistra"
    }]
  },
  {
    "code" : "1000076",
    "display" : "Stridor rechts",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stridor rechts"
    },
    {
      "language" : "fr-CH",
      "value" : "stridor à droite"
    },
    {
      "language" : "it-CH",
      "value" : "stridore a destra"
    }]
  },
  {
    "code" : "1000077",
    "display" : "Respiratory crackles left",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rasselgeräusche links"
    },
    {
      "language" : "fr-CH",
      "value" : "râles à gauche"
    },
    {
      "language" : "it-CH",
      "value" : "crepitii a sinistra"
    }]
  },
  {
    "code" : "1000078",
    "display" : "Respiratory crackles right",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rasselgeräusche rechts"
    },
    {
      "language" : "fr-CH",
      "value" : "râles à droite"
    },
    {
      "language" : "it-CH",
      "value" : "crepitii a destra"
    }]
  },
  {
    "code" : "1000079",
    "display" : "Crowd",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Personenansammlung"
    },
    {
      "language" : "fr-CH",
      "value" : "foule"
    },
    {
      "language" : "it-CH",
      "value" : "folla"
    }]
  },
  {
    "code" : "1000080",
    "display" : "Person, unknown",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Drittperson unbekannt"
    },
    {
      "language" : "fr-CH",
      "value" : "tierce personne inconnue"
    },
    {
      "language" : "it-CH",
      "value" : "terza persona sconosciuta"
    }]
  },
  {
    "code" : "1000081",
    "display" : "Person, known",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Drittperson bekannt"
    },
    {
      "language" : "fr-CH",
      "value" : "tierce personne connue"
    },
    {
      "language" : "it-CH",
      "value" : "terza persona conosciuta"
    }]
  },
  {
    "code" : "1000082",
    "display" : "Organisation point of departure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Organisation des Abfahrtsortes"
    },
    {
      "language" : "fr-CH",
      "value" : "organisation du lieu de départ"
    },
    {
      "language" : "it-CH",
      "value" : "organizzazione del luogo di partenza"
    }]
  },
  {
    "code" : "1000083",
    "display" : "Organisation point of arrival",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Organisation Zielort"
    },
    {
      "language" : "fr-CH",
      "value" : "organisation du lieu d'arrivée"
    },
    {
      "language" : "it-CH",
      "value" : "organizzazione del luogo di arrivo"
    }]
  },
  {
    "code" : "1000084",
    "display" : "Non-professional",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Laie"
    },
    {
      "language" : "fr-CH",
      "value" : "témoin"
    },
    {
      "language" : "it-CH",
      "value" : "laico"
    }]
  },
  {
    "code" : "1000085",
    "display" : "Vacuum pillow",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vakuumkissen"
    },
    {
      "language" : "fr-CH",
      "value" : "attelle à dépression"
    },
    {
      "language" : "it-CH",
      "value" : "stecca a depressione"
    }]
  },
  {
    "code" : "1000086",
    "display" : "Vacuum mattress",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vakuummatratze"
    },
    {
      "language" : "fr-CH",
      "value" : "matelas coquille"
    },
    {
      "language" : "it-CH",
      "value" : "materasso a depressione"
    }]
  },
  {
    "code" : "1000087",
    "display" : "Carrying chair",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tragestuhl"
    },
    {
      "language" : "fr-CH",
      "value" : "chaise de transport"
    },
    {
      "language" : "it-CH",
      "value" : "sedia di trasporto"
    }]
  },
  {
    "code" : "1000088",
    "display" : "KED system",
    "designation" : [{
      "language" : "de-CH",
      "value" : "KED-System"
    },
    {
      "language" : "fr-CH",
      "value" : "KED"
    },
    {
      "language" : "it-CH",
      "value" : "KED"
    }]
  },
  {
    "code" : "1000089",
    "display" : "Sam Splint",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sam Splint"
    },
    {
      "language" : "fr-CH",
      "value" : "attelle"
    },
    {
      "language" : "it-CH",
      "value" : "stecca"
    }]
  },
  {
    "code" : "1000090",
    "display" : "Sam Sling",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sam Sling"
    },
    {
      "language" : "fr-CH",
      "value" : "ceinture pelvienne"
    },
    {
      "language" : "it-CH",
      "value" : "cintura pelvica"
    }]
  },
  {
    "code" : "1000091",
    "display" : "Maxi Cosi",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Maxi Cosi"
    },
    {
      "language" : "fr-CH",
      "value" : "siège pour enfant"
    },
    {
      "language" : "it-CH",
      "value" : "seggiolino per bambini"
    }]
  },
  {
    "code" : "1000092",
    "display" : "Property damage",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sachschaden"
    },
    {
      "language" : "fr-CH",
      "value" : "dommages à la propriété"
    },
    {
      "language" : "it-CH",
      "value" : "danni alla proprietà"
    }]
  },
  {
    "code" : "1000093",
    "display" : "Violation of personal integrity",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verletzung der persönlichen Integrität"
    },
    {
      "language" : "fr-CH",
      "value" : "atteinte à l'intégrité de la personne"
    },
    {
      "language" : "it-CH",
      "value" : "violazione dell'integrità personale"
    }]
  },
  {
    "code" : "1000094",
    "display" : "Obstruction of mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Behinderung des Einsatzes"
    },
    {
      "language" : "fr-CH",
      "value" : "obstacle au bon déroulement de la mission"
    },
    {
      "language" : "it-CH",
      "value" : "ostacolo al buon svolgimento della missione"
    }]
  },
  {
    "code" : "1000095",
    "display" : "Escort",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Begleitperson"
    },
    {
      "language" : "fr-CH",
      "value" : "accompagnateur"
    },
    {
      "language" : "it-CH",
      "value" : "accompagnatore"
    }]
  },
  {
    "code" : "1000096",
    "display" : "Inheritor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erben"
    },
    {
      "language" : "fr-CH",
      "value" : "héritiers"
    },
    {
      "language" : "it-CH",
      "value" : "eredi"
    }]
  },
  {
    "code" : "1000097",
    "display" : "Principal",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auftraggeber"
    },
    {
      "language" : "fr-CH",
      "value" : "mandant"
    },
    {
      "language" : "it-CH",
      "value" : "mandante"
    }]
  },
  {
    "code" : "1000098",
    "display" : "Legal representative",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gesetzlicher Vertreter"
    },
    {
      "language" : "fr-CH",
      "value" : "représentant légal"
    },
    {
      "language" : "it-CH",
      "value" : "rappresentante legale"
    }]
  },
  {
    "code" : "1000099",
    "display" : "Parents",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Eltern"
    },
    {
      "language" : "fr-CH",
      "value" : "parents"
    },
    {
      "language" : "it-CH",
      "value" : "genitori"
    }]
  },
  {
    "code" : "1000101",
    "display" : "Seated",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sitzend"
    },
    {
      "language" : "fr-CH",
      "value" : "assis"
    },
    {
      "language" : "it-CH",
      "value" : "seduto"
    }]
  },
  {
    "code" : "1000102",
    "display" : "Partly lying",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Halb liegend"
    },
    {
      "language" : "fr-CH",
      "value" : "semi-assis"
    },
    {
      "language" : "it-CH",
      "value" : "semiseduto"
    }]
  },
  {
    "code" : "1000103",
    "display" : "Lying",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Liegend"
    },
    {
      "language" : "fr-CH",
      "value" : "couché"
    },
    {
      "language" : "it-CH",
      "value" : "sdraiato"
    }]
  },
  {
    "code" : "1000104",
    "display" : "Legs up",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beine hoch"
    },
    {
      "language" : "fr-CH",
      "value" : "jambes surélevées"
    },
    {
      "language" : "it-CH",
      "value" : "gambe rialzate"
    }]
  },
  {
    "code" : "1000105",
    "display" : "Legs down",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beine tief"
    },
    {
      "language" : "fr-CH",
      "value" : "jambes en bas"
    },
    {
      "language" : "it-CH",
      "value" : "gambe in giù"
    }]
  },
  {
    "code" : "1000106",
    "display" : "Knee kick",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Knieknick"
    },
    {
      "language" : "fr-CH",
      "value" : "coup de genou"
    },
    {
      "language" : "it-CH",
      "value" : "ginocchia piegate"
    }]
  },
  {
    "code" : "1000107",
    "display" : "Abdominal position",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bauchlage"
    },
    {
      "language" : "fr-CH",
      "value" : "décubitus ventral"
    },
    {
      "language" : "it-CH",
      "value" : "decubito prono"
    }]
  },
  {
    "code" : "1000108",
    "display" : "Side position left",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Seitenlage links"
    },
    {
      "language" : "fr-CH",
      "value" : "décubitus latéral gauche"
    },
    {
      "language" : "it-CH",
      "value" : "decubito laterale sinistro"
    }]
  },
  {
    "code" : "1000109",
    "display" : "Side position right",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Seitenlage rechts"
    },
    {
      "language" : "fr-CH",
      "value" : "décubitus latéral droit"
    },
    {
      "language" : "it-CH",
      "value" : "decubito laterale destro"
    }]
  },
  {
    "code" : "1000110",
    "display" : "Emergency mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Notfall-Einsatz"
    },
    {
      "language" : "fr-CH",
      "value" : "mission d'urgence"
    },
    {
      "language" : "it-CH",
      "value" : "missione di emergenza"
    }]
  },
  {
    "code" : "1000111",
    "display" : "Relocation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verlegung zwischen Institutionen"
    },
    {
      "language" : "fr-CH",
      "value" : "transferts entre institutions"
    },
    {
      "language" : "it-CH",
      "value" : "trasferimenti tra istituzioni"
    }]
  },
  {
    "code" : "1000112",
    "display" : "Shuttle for emergency doctor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Notarzt-Zubringer"
    },
    {
      "language" : "fr-CH",
      "value" : "véhicule SMUR"
    },
    {
      "language" : "it-CH",
      "value" : "automedica"
    }]
  },
  {
    "code" : "1000113",
    "display" : "Incubator transport",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Isolettentransport"
    },
    {
      "language" : "fr-CH",
      "value" : "transport isolette"
    },
    {
      "language" : "it-CH",
      "value" : "trasporto con isoletta"
    }]
  },
  {
    "code" : "1000114",
    "display" : "Neonatology mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Neonatologischer Einsatz"
    },
    {
      "language" : "fr-CH",
      "value" : "intervention néonatale"
    },
    {
      "language" : "it-CH",
      "value" : "intervento neonatale"
    }]
  },
  {
    "code" : "1000115",
    "display" : "Return transport",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rücktransport von Untersuchung"
    },
    {
      "language" : "fr-CH",
      "value" : "transport de retour après examen"
    },
    {
      "language" : "it-CH",
      "value" : "trasporto di ritorno dopo esame"
    }]
  },
  {
    "code" : "1000116",
    "display" : "Intervention mission police",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Interventionseinsatz Polizei"
    },
    {
      "language" : "fr-CH",
      "value" : "intervention pour la police"
    },
    {
      "language" : "it-CH",
      "value" : "intervento per la polizia"
    }]
  },
  {
    "code" : "1000117",
    "display" : "Self-referral",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Selbsteinweisung / Krankentransport"
    },
    {
      "language" : "fr-CH",
      "value" : "auto-admission"
    },
    {
      "language" : "it-CH",
      "value" : "auto-ricovero"
    }]
  },
  {
    "code" : "1000118",
    "display" : "Stretcher mission",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Einsatz Stretcher"
    },
    {
      "language" : "fr-CH",
      "value" : "intervention avec brancard"
    },
    {
      "language" : "it-CH",
      "value" : "intervento con barella"
    }]
  },
  {
    "code" : "1000119",
    "display" : "Mission for partner",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Einsatz für Vertragspartner"
    },
    {
      "language" : "fr-CH",
      "value" : "intervention pour les partenaires contractuels"
    },
    {
      "language" : "it-CH",
      "value" : "intervento per i partner contrattuali"
    }]
  },
  {
    "code" : "1000120",
    "display" : "Involuntary commitment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fürsorgerische Unterbringung"
    },
    {
      "language" : "fr-CH",
      "value" : "hospitalisation non consensuelle"
    },
    {
      "language" : "it-CH",
      "value" : "ricovero non consensuale"
    }]
  },
  {
    "code" : "1000121",
    "display" : "Service on place",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Dienstleistung vor Ort (DVO)"
    },
    {
      "language" : "fr-CH",
      "value" : "service sur place"
    },
    {
      "language" : "it-CH",
      "value" : "servizio sul posto"
    }]
  },
  {
    "code" : "1000122",
    "display" : "Referral by doctor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ärztliche Einweisung"
    },
    {
      "language" : "fr-CH",
      "value" : "admission médicale"
    },
    {
      "language" : "it-CH",
      "value" : "ricovero medico"
    }]
  },
  {
    "code" : "1000123",
    "display" : "Refusal of transport",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Transportverweigerung"
    },
    {
      "language" : "fr-CH",
      "value" : "refus de transport"
    },
    {
      "language" : "it-CH",
      "value" : "rifiuto di trasporto"
    }]
  },
  {
    "code" : "1000124",
    "display" : "Nebulize with H2O2",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vernebelung H2O2"
    },
    {
      "language" : "fr-CH",
      "value" : "nébulisation avec H2O2"
    },
    {
      "language" : "it-CH",
      "value" : "nebulizzazione con H2O2"
    }]
  },
  {
    "code" : "1000125",
    "display" : "Scrub disinfection with H2O2",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Scheuer-Wisch-Desinfektion H2O2"
    },
    {
      "language" : "fr-CH",
      "value" : "désinfection par frottement avec H2O2"
    },
    {
      "language" : "it-CH",
      "value" : "disinfezione con strofinamento con H2O2"
    }]
  },
  {
    "code" : "1000126",
    "display" : "Wedding ring",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ehering"
    },
    {
      "language" : "fr-CH",
      "value" : "alliance"
    },
    {
      "language" : "it-CH",
      "value" : "fede nuziale"
    }]
  },
  {
    "code" : "1000127",
    "display" : "Wallet",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Portemonnaie"
    },
    {
      "language" : "fr-CH",
      "value" : "porte-monnaie"
    },
    {
      "language" : "it-CH",
      "value" : "borsellino"
    }]
  },
  {
    "code" : "1000128",
    "display" : "Wrist watch",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Armbanduhr"
    },
    {
      "language" : "fr-CH",
      "value" : "montre-bracelet"
    },
    {
      "language" : "it-CH",
      "value" : "orologio da polso"
    }]
  },
  {
    "code" : "1000129",
    "display" : "Fingerring",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fingerring"
    },
    {
      "language" : "fr-CH",
      "value" : "bague"
    },
    {
      "language" : "it-CH",
      "value" : "anello"
    }]
  },
  {
    "code" : "1000130",
    "display" : "Necklace",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Halskette"
    },
    {
      "language" : "fr-CH",
      "value" : "collier"
    },
    {
      "language" : "it-CH",
      "value" : "collana"
    }]
  },
  {
    "code" : "1000131",
    "display" : "Billfold",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Brieftasche"
    },
    {
      "language" : "fr-CH",
      "value" : "portefeuille"
    },
    {
      "language" : "it-CH",
      "value" : "portafogli"
    }]
  },
  {
    "code" : "1000132",
    "display" : "Handbag",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Handtasche"
    },
    {
      "language" : "fr-CH",
      "value" : "sac à main"
    },
    {
      "language" : "it-CH",
      "value" : "borsetta"
    }]
  },
  {
    "code" : "1000133",
    "display" : "Bag",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tasche"
    },
    {
      "language" : "fr-CH",
      "value" : "sac"
    },
    {
      "language" : "it-CH",
      "value" : "borsa"
    }]
  },
  {
    "code" : "1000134",
    "display" : "No, siren necessary",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nein, Sondersignal notwendig"
    },
    {
      "language" : "fr-CH",
      "value" : "non, sirène nécessaire"
    },
    {
      "language" : "it-CH",
      "value" : "no, segnali prioritari necessari"
    }]
  },
  {
    "code" : "1000135",
    "display" : "No, siren not necessary",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nein, Sondersignal nicht notwendig"
    },
    {
      "language" : "fr-CH",
      "value" : "non, sirène non nécessaire"
    },
    {
      "language" : "it-CH",
      "value" : "no, segnali prioritari non necessari"
    }]
  },
  {
    "code" : "1000138",
    "display" : "Flight assistant",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungsspezialist Helikopter"
    },
    {
      "language" : "fr-CH",
      "value" : "assistant de vol"
    },
    {
      "language" : "it-CH",
      "value" : "assistente di volo"
    }]
  },
  {
    "code" : "1000139",
    "display" : "3pol EKG",
    "designation" : [{
      "language" : "de-CH",
      "value" : "3pol EKG"
    },
    {
      "language" : "fr-CH",
      "value" : "ECG 3 dérivations"
    },
    {
      "language" : "it-CH",
      "value" : "ECG 3 derivazioni"
    }]
  },
  {
    "code" : "1000140",
    "display" : "4pol EKG",
    "designation" : [{
      "language" : "de-CH",
      "value" : "4pol EKG"
    },
    {
      "language" : "fr-CH",
      "value" : "ECG 4 dérivations"
    },
    {
      "language" : "it-CH",
      "value" : "ECG 4 derivazioni"
    }]
  },
  {
    "code" : "1000141",
    "display" : "12pol EKG",
    "designation" : [{
      "language" : "de-CH",
      "value" : "12pol EKG"
    },
    {
      "language" : "fr-CH",
      "value" : "ECG 12 dérivations"
    },
    {
      "language" : "it-CH",
      "value" : "ECG 12 derivazioni"
    }]
  },
  {
    "code" : "1000142",
    "display" : "First responder",
    "designation" : [{
      "language" : "de-CH",
      "value" : "First responder"
    },
    {
      "language" : "fr-CH",
      "value" : "first responder"
    },
    {
      "language" : "it-CH",
      "value" : "first responder"
    }]
  },
  {
    "code" : "1000143",
    "display" : "First-degree frostbite",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erfrierung 1. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "gelure du 1er degré"
    },
    {
      "language" : "it-CH",
      "value" : "congelamento di 1° grado"
    }]
  },
  {
    "code" : "1000144",
    "display" : "Second-degree frostbite",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erfrierung 2. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "gelure du 2e degré"
    },
    {
      "language" : "it-CH",
      "value" : "congelamento di 2° grado"
    }]
  },
  {
    "code" : "1000145",
    "display" : "Third-degree frostbite",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erfrierung 3. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "gelure du 3e degré"
    },
    {
      "language" : "it-CH",
      "value" : "congelamento di 3° grado"
    }]
  },
  {
    "code" : "1000146",
    "display" : "Fourth-degree frostbite",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erfrierung 4. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "gelure du 4e degré"
    },
    {
      "language" : "it-CH",
      "value" : "congelamento di 4° grado"
    }]
  },
  {
    "code" : "1000147",
    "display" : "First-degree burn",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verbrennung 1. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "brûlure au 1er degré"
    },
    {
      "language" : "it-CH",
      "value" : "ustione di 1. grado"
    }]
  },
  {
    "code" : "1000148",
    "display" : "Second-degree burn",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verbrennung 2. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "brûlure au 2ème degré"
    },
    {
      "language" : "it-CH",
      "value" : "ustione di 2. grado"
    }]
  },
  {
    "code" : "1000149",
    "display" : "Third-degree burn",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verbrennung 3. Grades"
    },
    {
      "language" : "fr-CH",
      "value" : "brûlure au 3ème degré"
    },
    {
      "language" : "it-CH",
      "value" : "ustione di 3. grado"
    }]
  },
  {
    "code" : "1000150",
    "display" : "On pain stimulus",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auf Schmerzreiz"
    },
    {
      "language" : "fr-CH",
      "value" : "à la douleur"
    },
    {
      "language" : "it-CH",
      "value" : "allo stimolo doloroso"
    }]
  },
  {
    "code" : "1000151",
    "display" : "On request",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auf Aufforderung"
    },
    {
      "language" : "fr-CH",
      "value" : "à la demande"
    },
    {
      "language" : "it-CH",
      "value" : "allo stimolo verbale"
    }]
  },
  {
    "code" : "1000152",
    "display" : "Spontaneous",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Spontan"
    },
    {
      "language" : "fr-CH",
      "value" : "spontanée"
    },
    {
      "language" : "it-CH",
      "value" : "spontanea"
    }]
  },
  {
    "code" : "1000153",
    "display" : "Stretching",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auf Schmerz Strecksynergismen"
    },
    {
      "language" : "fr-CH",
      "value" : "extension stéréotypée"
    },
    {
      "language" : "it-CH",
      "value" : "estensione delle estremità allo stimolo doloroso"
    }]
  },
  {
    "code" : "1000154",
    "display" : "Bending",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auf Schmerz Beugesynergismen"
    },
    {
      "language" : "fr-CH",
      "value" : "flexion stéréotypée"
    },
    {
      "language" : "it-CH",
      "value" : "anormale flessione allo stimolo doloroso"
    }]
  },
  {
    "code" : "1000155",
    "display" : "Undirected defense",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ungezielte Schmerzabwehr"
    },
    {
      "language" : "fr-CH",
      "value" : "évitement désorienté"
    },
    {
      "language" : "it-CH",
      "value" : "retrae / flette ma non localizza il dolore"
    }]
  },
  {
    "code" : "1000156",
    "display" : "Directed defense",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gezielte Schmerzabwehr"
    },
    {
      "language" : "fr-CH",
      "value" : "évitement orienté"
    },
    {
      "language" : "it-CH",
      "value" : "retrae / flette localizza il dolore"
    }]
  },
  {
    "code" : "1000157",
    "display" : "Take orders",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Befolgt Aufforderungen"
    },
    {
      "language" : "fr-CH",
      "value" : "aux ordres"
    },
    {
      "language" : "it-CH",
      "value" : "obbedisce ai comandi"
    }]
  },
  {
    "code" : "1000158",
    "display" : "Incomprehensible sounds",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unverständliche Laute"
    },
    {
      "language" : "fr-CH",
      "value" : "sons incompréhensibles"
    },
    {
      "language" : "it-CH",
      "value" : "suoni incomprensibili"
    }]
  },
  {
    "code" : "1000159",
    "display" : "Incoherent words",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unzusammenhängende Worte"
    },
    {
      "language" : "fr-CH",
      "value" : "inappropriée"
    },
    {
      "language" : "it-CH",
      "value" : "parla e pronuncia parole, ma incoerenti"
    }]
  },
  {
    "code" : "1000160",
    "display" : "Conversational, disoriented",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Konversationsfähig, desorientiert"
    },
    {
      "language" : "fr-CH",
      "value" : "confuse"
    },
    {
      "language" : "it-CH",
      "value" : "confusione, frasi sconnesse"
    }]
  },
  {
    "code" : "1000161",
    "display" : "Conversational, oriented",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Konversationsfähig, orientiert"
    },
    {
      "language" : "fr-CH",
      "value" : "normale"
    },
    {
      "language" : "it-CH",
      "value" : "paziente orientato, conversazione appropriata"
    }]
  },
  {
    "code" : "1000171",
    "display" : "Arrival time emergency doctor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ankunftszeit Notarzt/Notärztin"
    },
    {
      "language" : "fr-CH",
      "value" : "heure d'arrivée médecin d'urgence"
    },
    {
      "language" : "it-CH",
      "value" : "orario di arrivo medico d'urgenza"
    }]
  },
  {
    "code" : "1000172",
    "display" : "Pick-up time emergency doctor",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Abholzeit Notarzt/Notärztin"
    },
    {
      "language" : "fr-CH",
      "value" : "heure de prise en charge médecin d'urgence"
    },
    {
      "language" : "it-CH",
      "value" : "orario di prelievo medico d'urgenza"
    }]
  },
  {
    "code" : "1000200",
    "display" : "Intoxication with substances",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Intoxikation Substanzen"
    },
    {
      "language" : "fr-CH",
      "value" : "intoxication aux substances"
    },
    {
      "language" : "it-CH",
      "value" : "intossicazione da sostanze"
    }]
  },
  {
    "code" : "1000201",
    "display" : "Other intoxication",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige Intoxikationen"
    },
    {
      "language" : "fr-CH",
      "value" : "autres intoxications"
    },
    {
      "language" : "it-CH",
      "value" : "altre intossicazioni"
    }]
  },
  {
    "code" : "1000202",
    "display" : "Psychological decompensation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Psychische Dekompensation"
    },
    {
      "language" : "fr-CH",
      "value" : "décompensation psychique"
    },
    {
      "language" : "it-CH",
      "value" : "scompenso psichico"
    }]
  },
  {
    "code" : "1000203",
    "display" : "Other mental and behavioral disorder",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige psychische und Verhaltensstörungen"
    },
    {
      "language" : "fr-CH",
      "value" : "autres troubles psychiques et du comportement"
    },
    {
      "language" : "it-CH",
      "value" : "altri disturbi psichici e del comportamento"
    }]
  },
  {
    "code" : "1000204",
    "display" : "Other disease of the respiratory system",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige Krankheiten des Atmungssystems"
    },
    {
      "language" : "fr-CH",
      "value" : "autres maladies du système respiratoire"
    },
    {
      "language" : "it-CH",
      "value" : "altre malattie del sistema respiratorio"
    }]
  },
  {
    "code" : "1000205",
    "display" : "Other cardiovascular disease",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige Erkrankung Herz-Kreislauf"
    },
    {
      "language" : "fr-CH",
      "value" : "autres maladies cardiovasculaires"
    },
    {
      "language" : "it-CH",
      "value" : "altre malattie cardiovascolari"
    }]
  },
  {
    "code" : "1000206",
    "display" : "Venous or arterial vascular occlusion",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gefässverschluss venös/arteriell"
    },
    {
      "language" : "fr-CH",
      "value" : "occlusion vasculaire veineuse/artérielle"
    },
    {
      "language" : "it-CH",
      "value" : "occlusione vascolare venosa/arteriosa"
    }]
  },
  {
    "code" : "1000207",
    "display" : "Aortic aneurysm or aortic dissection",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Aortenaneurysma, Aortendissektion"
    },
    {
      "language" : "fr-CH",
      "value" : "anévrisme aortique, dissection aortique"
    },
    {
      "language" : "it-CH",
      "value" : "aneurisma aortico, dissezione aortica"
    }]
  },
  {
    "code" : "1000208",
    "display" : "Endocarditis or pericarditis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Endokarditis, Perikarditis"
    },
    {
      "language" : "fr-CH",
      "value" : "endocardite, péricardite"
    },
    {
      "language" : "it-CH",
      "value" : "endocardite, pericardite"
    }]
  },
  {
    "code" : "1000209",
    "display" : "Non-hemorrhagic shock",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nicht-hämorrhagischer Schock"
    },
    {
      "language" : "fr-CH",
      "value" : "choc non hémorragique"
    },
    {
      "language" : "it-CH",
      "value" : "shock non emorragico"
    }]
  },
  {
    "code" : "1000210",
    "display" : "Urinary tract infection or urosepsis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Harnwegsinfekt / Urosepsis"
    },
    {
      "language" : "fr-CH",
      "value" : "infection urinaire / urosepsis"
    },
    {
      "language" : "it-CH",
      "value" : "infezione delle vie urinarie / urosepsi"
    }]
  },
  {
    "code" : "1000211",
    "display" : "Urinary catheter or suprapubic catheter problem",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Blasenkatheter-/Cystofixproblematik"
    },
    {
      "language" : "fr-CH",
      "value" : "problème de sonde vésicale / cystofixe"
    },
    {
      "language" : "it-CH",
      "value" : "problemi con catetere vescicale / cistofisso"
    }]
  },
  {
    "code" : "1000212",
    "display" : "Disease of the gallbladder, liver or pancreas",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Krankheiten Galle, Leber und Pankreas"
    },
    {
      "language" : "fr-CH",
      "value" : "maladies de la vésicule biliaire, du foie et du pancréas"
    },
    {
      "language" : "it-CH",
      "value" : "malattie della colecisti, del fegato e del pancreas"
    }]
  },
  {
    "code" : "1000213",
    "display" : "Pressure injury or injury from prolonged lying",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Dekubitus / Liegetrauma"
    },
    {
      "language" : "fr-CH",
      "value" : "escarre / trauma de décubitus"
    },
    {
      "language" : "it-CH",
      "value" : "piaga da decubito / trauma da posizione"
    }]
  },
  {
    "code" : "1000214",
    "display" : "Self-care deficit or social indication",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Selbstpflegedefizit / Soziale Indikation"
    },
    {
      "language" : "fr-CH",
      "value" : "déficit d'autosoins / indication sociale"
    },
    {
      "language" : "it-CH",
      "value" : "deficit di autocura / indicazione sociale"
    }]
  },
  {
    "code" : "1000215",
    "display" : "Malaise or weakness",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unwohlsein / Schwäche"
    },
    {
      "language" : "fr-CH",
      "value" : "malaise / faiblesse"
    },
    {
      "language" : "it-CH",
      "value" : "malessere / debolezza"
    }]
  },
  {
    "code" : "1000216",
    "display" : "Other endocrine disorder",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige endokrine Störungen"
    },
    {
      "language" : "fr-CH",
      "value" : "autres troubles endocriniens"
    },
    {
      "language" : "it-CH",
      "value" : "altri disturbi endocrini"
    }]
  },
  {
    "code" : "1000217",
    "display" : "Other ear, nose and throat disease",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige Erkrankung HNO"
    },
    {
      "language" : "fr-CH",
      "value" : "autres maladies ORL"
    },
    {
      "language" : "it-CH",
      "value" : "altre malattie ORL"
    }]
  },
  {
    "code" : "1000218",
    "display" : "Infection without organ assignment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Infektion ohne Organzuordnung"
    },
    {
      "language" : "fr-CH",
      "value" : "infection sans localisation organique"
    },
    {
      "language" : "it-CH",
      "value" : "infezione senza localizzazione d'organo"
    }]
  },
  {
    "code" : "1000219",
    "display" : "Other neurological disorder",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige neurologische Störungen"
    },
    {
      "language" : "fr-CH",
      "value" : "autres troubles neurologiques"
    },
    {
      "language" : "it-CH",
      "value" : "altri disturbi neurologici"
    }]
  },
  {
    "code" : "1000220",
    "display" : "Headache or migraine",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Kopfschmerzen / Migräne"
    },
    {
      "language" : "fr-CH",
      "value" : "céphalées / migraine"
    },
    {
      "language" : "it-CH",
      "value" : "cefalea / emicrania"
    }]
  },
  {
    "code" : "1000221",
    "display" : "Spontaneous abortion or bleeding in pregnancy",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Spontanabort, Blutung in der Schwangerschaft"
    },
    {
      "language" : "fr-CH",
      "value" : "fausse couche, hémorragie pendant la grossesse"
    },
    {
      "language" : "it-CH",
      "value" : "aborto spontaneo, emorragia in gravidanza"
    }]
  },
  {
    "code" : "1000222",
    "display" : "Labor contractions",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Wehentätigkeit"
    },
    {
      "language" : "fr-CH",
      "value" : "activité utérine / contractions"
    },
    {
      "language" : "it-CH",
      "value" : "attività uterina / contrazioni"
    }]
  },
  {
    "code" : "1000223",
    "display" : "Other disease of the sense organs",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sonstige Erkrankung der Sinnesorgane"
    },
    {
      "language" : "fr-CH",
      "value" : "autres maladies des organes sensoriels"
    },
    {
      "language" : "it-CH",
      "value" : "altre malattie degli organi di senso"
    }]
  },
  {
    "code" : "1000224",
    "display" : "Technical cause (pacemaker, ICD, insulin pump etc.)",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Technische Ursache (Pacer, ICD, Insulinpumpe etc.)"
    },
    {
      "language" : "fr-CH",
      "value" : "cause technique (pacemaker, DAI, pompe à insuline, etc.)"
    },
    {
      "language" : "it-CH",
      "value" : "causa tecnica (pacemaker, ICD, pompa per insulina, ecc.)"
    }]
  },
  {
    "code" : "1000225",
    "display" : "Healthy or uninjured",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gesund / unverletzt"
    },
    {
      "language" : "fr-CH",
      "value" : "sain / non blessé"
    },
    {
      "language" : "it-CH",
      "value" : "sano / non ferito"
    }]
  },
  {
    "code" : "1000226",
    "display" : "Pain of unknown origin",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schmerzen unklarer Genese"
    },
    {
      "language" : "fr-CH",
      "value" : "douleurs d'origine indéterminée"
    },
    {
      "language" : "it-CH",
      "value" : "dolore di origine indeterminata"
    }]
  },
  {
    "code" : "1000227",
    "display" : "Complication of treatment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Komplikationen einer Behandlung"
    },
    {
      "language" : "fr-CH",
      "value" : "complications d'un traitement"
    },
    {
      "language" : "it-CH",
      "value" : "complicazioni di un trattamento"
    }]
  },
  {
    "code" : "1000228",
    "display" : "Pelvis or hip",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Becken / Hüfte"
    },
    {
      "language" : "fr-CH",
      "value" : "bassin / hanche"
    },
    {
      "language" : "it-CH",
      "value" : "bacino / anca"
    }]
  },
  {
    "code" : "1000232",
    "display" : "Back or spine",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rücken / Wirbelsäule"
    },
    {
      "language" : "fr-CH",
      "value" : "dos / colonne vertébrale"
    },
    {
      "language" : "it-CH",
      "value" : "schiena / colonna vertebrale"
    }]
  },
  {
    "code" : "1000233",
    "display" : "Hyperthermia or hypothermia",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Hyper- / Hypothermie"
    },
    {
      "language" : "fr-CH",
      "value" : "hyper- / hypothermie"
    },
    {
      "language" : "it-CH",
      "value" : "iper- / ipotermia"
    }]
  },
  {
    "code" : "1000234",
    "display" : "Inhalation injury",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Inhalationstrauma"
    },
    {
      "language" : "fr-CH",
      "value" : "trauma par inhalation"
    },
    {
      "language" : "it-CH",
      "value" : "trauma da inalazione"
    }]
  },
  {
    "code" : "1000235",
    "display" : "Strangulation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Strangulation"
    },
    {
      "language" : "fr-CH",
      "value" : "strangulation"
    },
    {
      "language" : "it-CH",
      "value" : "strangolamento"
    }]
  },
  {
    "code" : "1000236",
    "display" : "Electrical injury or lightning strike",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stromunfall/Blitzschlag"
    },
    {
      "language" : "fr-CH",
      "value" : "électrocution / foudroiement"
    },
    {
      "language" : "it-CH",
      "value" : "folgorazione / fulminazione"
    }]
  },
  {
    "code" : "1000237",
    "display" : "Diving accident",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tauchunfall"
    },
    {
      "language" : "fr-CH",
      "value" : "accident de plongée"
    },
    {
      "language" : "it-CH",
      "value" : "incidente da immersione"
    }]
  },
  {
    "code" : "1000238",
    "display" : "Foreign body in the airway or traumatic bolus aspiration",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fremdkörper in Atemwegen / traumatisches Bolusgeschehen"
    },
    {
      "language" : "fr-CH",
      "value" : "corps étranger dans les voies respiratoires / fausse route traumatique"
    },
    {
      "language" : "it-CH",
      "value" : "corpo estraneo nelle vie respiratorie / inalazione traumatica"
    }]
  },
  {
    "code" : "1000239",
    "display" : "Closed fracture",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fraktur geschlossen"
    },
    {
      "language" : "fr-CH",
      "value" : "fracture fermée"
    },
    {
      "language" : "it-CH",
      "value" : "frattura chiusa"
    }]
  },
  {
    "code" : "1000240",
    "display" : "Dislocation, sprain, strain or contusion",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Luxation / Verstauchung / Zerrung / Quetschung"
    },
    {
      "language" : "fr-CH",
      "value" : "luxation / entorse / élongation / contusion"
    },
    {
      "language" : "it-CH",
      "value" : "lussazione / distorsione / strappo / contusione"
    }]
  },
  {
    "code" : "1000241",
    "display" : "Gunshot or stab wound",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schuss-/Stichwunde"
    },
    {
      "language" : "fr-CH",
      "value" : "plaie par balle / par arme blanche"
    },
    {
      "language" : "it-CH",
      "value" : "ferita da arma da fuoco / da arma bianca"
    }]
  },
  {
    "code" : "1000242",
    "display" : "Lumbago or sciatica",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Lumbago / Ischialgie"
    },
    {
      "language" : "fr-CH",
      "value" : "lumbago / sciatique"
    },
    {
      "language" : "it-CH",
      "value" : "lombalgia / sciatalgia"
    }]
  },
  {
    "code" : "1100001",
    "display" : "Intervention",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Einsatz"
    },
    {
      "language" : "fr-CH",
      "value" : "intervention"
    },
    {
      "language" : "it-CH",
      "value" : "intervento"
    }]
  },
  {
    "code" : "1100003",
    "display" : "Administrative",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Administrativ"
    },
    {
      "language" : "fr-CH",
      "value" : "administratif"
    },
    {
      "language" : "it-CH",
      "value" : "amministrativo"
    }]
  },
  {
    "code" : "1100004",
    "display" : "Pretreatment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vorbehandlung"
    },
    {
      "language" : "fr-CH",
      "value" : "prétraitement"
    },
    {
      "language" : "it-CH",
      "value" : "pretrattamento"
    }]
  },
  {
    "code" : "1100005",
    "display" : "Anamnesis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Anamnese"
    },
    {
      "language" : "fr-CH",
      "value" : "anamnèse"
    },
    {
      "language" : "it-CH",
      "value" : "anamnesi"
    }]
  },
  {
    "code" : "1100006",
    "display" : "Findings",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Befund"
    },
    {
      "language" : "fr-CH",
      "value" : "résultats"
    },
    {
      "language" : "it-CH",
      "value" : "risultati"
    }]
  },
  {
    "code" : "1100007",
    "display" : "Diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Diagnosen"
    },
    {
      "language" : "fr-CH",
      "value" : "diagnostic"
    },
    {
      "language" : "it-CH",
      "value" : "diagnosi"
    }]
  },
  {
    "code" : "1100008",
    "display" : "Measures",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Massnahmen"
    },
    {
      "language" : "fr-CH",
      "value" : "mesures"
    },
    {
      "language" : "it-CH",
      "value" : "misure"
    }]
  },
  {
    "code" : "1100009",
    "display" : "Death",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Todesfall"
    },
    {
      "language" : "fr-CH",
      "value" : "décès"
    },
    {
      "language" : "it-CH",
      "value" : "decesso"
    }]
  },
  {
    "code" : "1100010",
    "display" : "Transport",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Transport"
    },
    {
      "language" : "fr-CH",
      "value" : "transport"
    },
    {
      "language" : "it-CH",
      "value" : "trasporto"
    }]
  },
  {
    "code" : "1100011",
    "display" : "Handover",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Übergabe"
    },
    {
      "language" : "fr-CH",
      "value" : "remise"
    },
    {
      "language" : "it-CH",
      "value" : "consegna"
    }]
  },
  {
    "code" : "A",
    "display" : "Wach, ansprechbar und orientiert",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Wach, ansprechbar und orientiert"
    },
    {
      "language" : "fr-CH",
      "value" : "alerte, réactif et orienté"
    },
    {
      "language" : "it-CH",
      "value" : "vigile, reattivo e orientato"
    }]
  },
  {
    "code" : "I",
    "display" : "Geringfügige Störung",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Geringfügige Störung"
    },
    {
      "language" : "fr-CH",
      "value" : "perturbation minime"
    },
    {
      "language" : "it-CH",
      "value" : "disturbo minimo"
    }]
  },
  {
    "code" : "II",
    "display" : "Leichte bis mässig schwere Störung",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Leichte bis mässig schwere Störung"
    },
    {
      "language" : "fr-CH",
      "value" : "perturbation mineure à modérément grave"
    },
    {
      "language" : "it-CH",
      "value" : "disturbo da lieve a moderatamente grave"
    }]
  },
  {
    "code" : "III",
    "display" : "Mässige bis schwere Störung",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Mässige bis schwere Störung"
    },
    {
      "language" : "fr-CH",
      "value" : "perturbation modérée à grave"
    },
    {
      "language" : "it-CH",
      "value" : "disturbo da moderato a grave"
    }]
  },
  {
    "code" : "IV",
    "display" : "Schwere Störung, lebensbedrohlich",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schwere Störung, lebensbedrohlich"
    },
    {
      "language" : "fr-CH",
      "value" : "perturbation grave, mettant la vie en danger"
    },
    {
      "language" : "it-CH",
      "value" : "grave disturbo, pericolo di morte"
    }]
  },
  {
    "code" : "NACA-V",
    "display" : "Akute Lebensgefahr",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Akute Lebensgefahr"
    },
    {
      "language" : "fr-CH",
      "value" : "danger de mort immédiat"
    },
    {
      "language" : "it-CH",
      "value" : "pericolo di morte imminente"
    }]
  },
  {
    "code" : "P",
    "display" : "Reaktion nur auf Schmerzreiz",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Reaktion nur auf Schmerzreiz"
    },
    {
      "language" : "fr-CH",
      "value" : "réaction uniquement au stimulus de la douleur"
    },
    {
      "language" : "it-CH",
      "value" : "reazione solo allo stimolo del dolore"
    }]
  },
  {
    "code" : "U",
    "display" : "Nicht ansprechbar, bewusstlos",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nicht ansprechbar, bewusstlos"
    },
    {
      "language" : "fr-CH",
      "value" : "inconscient, sans réaction"
    },
    {
      "language" : "it-CH",
      "value" : "incosciente, senza reazione"
    }]
  },
  {
    "code" : "V",
    "display" : "Reaktion nur bei lauter Ansprache",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Reaktion nur bei lauter Ansprache"
    },
    {
      "language" : "fr-CH",
      "value" : "réaction uniquement lorsque l'on parle fort"
    },
    {
      "language" : "it-CH",
      "value" : "reazione solo su stimolo verbale forte"
    }]
  },
  {
    "code" : "VI",
    "display" : "Reanimation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Reanimation"
    },
    {
      "language" : "fr-CH",
      "value" : "réanimation"
    },
    {
      "language" : "it-CH",
      "value" : "rianimazione"
    }]
  },
  {
    "code" : "VII",
    "display" : "Tod",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tod"
    },
    {
      "language" : "fr-CH",
      "value" : "mort"
    },
    {
      "language" : "it-CH",
      "value" : "morte"
    }]
  },
  {
    "code" : "MN",
    "display" : "Mission number",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Einsatznummer"
    },
    {
      "language" : "fr-CH",
      "value" : "numéro de la mission"
    },
    {
      "language" : "it-CH",
      "value" : "numero della missione"
    }]
  },
  {
    "code" : "IN",
    "display" : "Incident number",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ereignisnummer"
    },
    {
      "language" : "fr-CH",
      "value" : "numéro de l'événement"
    },
    {
      "language" : "it-CH",
      "value" : "numero dell'evento"
    }]
  }]
}

```
