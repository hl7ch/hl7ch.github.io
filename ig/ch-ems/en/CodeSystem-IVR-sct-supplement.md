# IVR SNOMED CT Translations - CH EMS (R4) v2.0.0

## CodeSystem: IVR SNOMED CT Translations 

This Code system is referenced in the definition of the following value sets:

* [IVR Infection Transport Precaution Personnel](ValueSet-IVR-VS-InfectPersPrecaution.md)
* [IVR Recovery Aid](ValueSet-IVR-VS-actRecovAid.md)
* [IVR Owner](ValueSet-IVR-VS-actRespiOwner.md)
* [IVR Ambulance Type](ValueSet-IVR-VS-ambulanceType.md)
* [IVR Transport Bedding](ValueSet-IVR-VS-bedding.md)
* [IVR Body Region](ValueSet-IVR-VS-bodyRegion.md)
* [IVR Death Manner](ValueSet-IVR-VS-deathManner.md)
* [IVR Diagnosis Type](ValueSet-IVR-VS-diagType.md)
* [IVR Diagnosis](ValueSet-IVR-VS-diagnosis.md)
* [IVR Event](ValueSet-IVR-VS-event.md)
* [IVR Eye Form](ValueSet-IVR-VS-eyeForm.md)
* [IVR Findings Airway](ValueSet-IVR-VS-findingsAirway.md)
* [IVR Formation](ValueSet-IVR-VS-formation.md)
* [IVR Hospital Priority](ValueSet-IVR-VS-hospitalPriority.md)
* [IVR Identification Source](ValueSet-IVR-VS-idSource.md)
* [IVR Intensity](ValueSet-IVR-VS-intensity.md)
* [IVR Laterality](ValueSet-IVR-VS-laterality.md)
* [IVR Location Type](ValueSet-IVR-VS-locationType.md)
* [IVR Person Role](ValueSet-IVR-VS-personRole.md)
* [IVR Pretreatment Type](ValueSet-IVR-VS-preTreatType.md)
* [IVR Pretreatment](ValueSet-IVR-VS-preTreatment.md)
* [IVR Blood Pressure Method](ValueSet-IVR-VS-pressureMethod.md)
* [IVR Procedure Airway Type](ValueSet-IVR-VS-procAirType.md)
* [IVR Pulse Method](ValueSet-IVR-VS-pulseMethod.md)
* [IVR Respiration Observation](ValueSet-IVR-VS-respirationObservation.md)
* [IVR Result](ValueSet-IVR-VS-result.md)
* [IVR Size](ValueSet-IVR-VS-size.md)
* [IVR Symptom](ValueSet-IVR-VS-symptom.md)
* [IVR Team Role](ValueSet-IVR-VS-teamRole.md)
* [IVR Transport Unit Disinfection](ValueSet-IVR-VS-transDisinfection.md)
* [IVR Urgency Adequate](ValueSet-IVR-VS-urgency-adequate.md)
* [IVR Valuables Type](ValueSet-IVR-VS-valType.md)
* [IVR Ventilation](ValueSet-IVR-VS-ventilation.md)
* [IVR Violence Form](ValueSet-IVR-VS-violenceForm.md)
* [IVR Violence Result](ValueSet-IVR-VS-violenceResult.md)
* [IVR Wound Treatment](ValueSet-IVR-VS-woundTreat.md)
* [IVR Yes/No/Unknown](ValueSet-IVR-VS-yesNoUnknown.md)

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "CodeSystem",
  "id" : "IVR-sct-supplement",
  "language" : "en",
  "url" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement",
  "version" : "2.0.0",
  "name" : "IVRSnomedCTSupplement",
  "title" : "IVR SNOMED CT Translations",
  "status" : "active",
  "experimental" : false,
  "date" : "2026-12-18T04:51:20+00:00",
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
  "description" : "Code system supplement with the German, French and Italian terms of the SNOMED CT concepts used in the IVR value sets. It contains the terms that the SNOMED CT Swiss Edition does not provide: the concept has no term in the language yet, or the IVR term differs from the preferred term of the Swiss Edition. For all other concepts and languages the preferred term of the Swiss Edition applies.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "content" : "supplement",
  "supplements" : "http://snomed.info/sct",
  "concept" : [{
    "code" : "409528009",
    "display" : "Surgical face mask",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Operationsmaske"
    },
    {
      "language" : "fr-CH",
      "value" : "masque chirurgical"
    },
    {
      "language" : "it-CH",
      "value" : "mascherina chirurgica"
    }]
  },
  {
    "code" : "469008007",
    "display" : "Airway protection face mask",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Atemschutzmaske"
    },
    {
      "language" : "it-CH",
      "value" : "maschera di protezione delle vie respiratorie"
    }]
  },
  {
    "code" : "38126007",
    "display" : "Protective glasses",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schutzbrille"
    },
    {
      "language" : "fr-CH",
      "value" : "lunettes de protection"
    },
    {
      "language" : "it-CH",
      "value" : "occhiali protettivi"
    }]
  },
  {
    "code" : "52291003",
    "display" : "Glove",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Handschuh"
    },
    {
      "language" : "fr-CH",
      "value" : "gant"
    },
    {
      "language" : "it-CH",
      "value" : "guanto"
    }]
  },
  {
    "code" : "156009",
    "display" : "Spine board",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungsbrett"
    },
    {
      "language" : "fr-CH",
      "value" : "planche de sauvetage"
    },
    {
      "language" : "it-CH",
      "value" : "asse spinale"
    }]
  },
  {
    "code" : "63562005",
    "display" : "Cervical collar",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Halskragen"
    },
    {
      "language" : "it-CH",
      "value" : "collare cervicale"
    }]
  },
  {
    "code" : "89149003",
    "display" : "Stretcher",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schaufelbahre"
    },
    {
      "language" : "fr-CH",
      "value" : "brancard cuillère"
    },
    {
      "language" : "it-CH",
      "value" : "barella cucchiaio"
    }]
  },
  {
    "code" : "257389003",
    "display" : "Lap belt",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beckengurt"
    },
    {
      "language" : "it-CH",
      "value" : "cintura pelvica"
    }]
  },
  {
    "code" : "74964007",
    "display" : "Other",
    "designation" : [{
      "language" : "it-CH",
      "value" : "altro"
    }]
  },
  {
    "code" : "409971007",
    "display" : "Emergency medical services",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungsdienst"
    },
    {
      "language" : "it-CH",
      "value" : "servizio di salvataggio"
    }]
  },
  {
    "code" : "83887000",
    "display" : "Rescue vehicle",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungswagen"
    },
    {
      "language" : "fr-CH",
      "value" : "véhicule de sauvetage"
    },
    {
      "language" : "it-CH",
      "value" : "veicolo di salvataggio"
    }]
  },
  {
    "code" : "465341007",
    "display" : "Automobile ambulance",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Einsatzambulanz"
    },
    {
      "language" : "fr-CH",
      "value" : "ambulance"
    },
    {
      "language" : "it-CH",
      "value" : "ambulanza"
    }]
  },
  {
    "code" : "55121009",
    "display" : "Light land transport vehicle",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Notarzt-Zubringer-Fahrzeug"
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
    "code" : "469233002",
    "display" : "Helicopter ambulance",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungshelikopter"
    },
    {
      "language" : "fr-CH",
      "value" : "hélicoptère de sauvetage"
    },
    {
      "language" : "it-CH",
      "value" : "elicottero di salvataggio"
    }]
  },
  {
    "code" : "73957001",
    "display" : "Air transport ambulance",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ambulanzflugzeug"
    },
    {
      "language" : "fr-CH",
      "value" : "avion-ambulance"
    },
    {
      "language" : "it-CH",
      "value" : "aeroambulanza"
    }]
  },
  {
    "code" : "423212001",
    "display" : "Trendelenburg positioning",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Trendelenburg-Lagerung"
    },
    {
      "language" : "fr-CH",
      "value" : "position de Trendelenburg"
    },
    {
      "language" : "it-CH",
      "value" : "posizione di Trendelenburg"
    }]
  },
  {
    "code" : "818983003",
    "display" : "Abdomen",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bauch"
    },
    {
      "language" : "it-CH",
      "value" : "addome"
    }]
  },
  {
    "code" : "81745001",
    "display" : "Eye structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Auge"
    },
    {
      "language" : "fr-CH",
      "value" : "œil"
    },
    {
      "language" : "it-CH",
      "value" : "occhio"
    }]
  },
  {
    "code" : "69536005",
    "display" : "Head structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Kopf (inkl. behaarte Kopfhaut)"
    },
    {
      "language" : "it-CH",
      "value" : "testa (incl. cuoio capelluto)"
    }]
  },
  {
    "code" : "127949000",
    "display" : "Elbow region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ellenbogen"
    },
    {
      "language" : "it-CH",
      "value" : "gomito"
    }]
  },
  {
    "code" : "56459004",
    "display" : "Foot structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Fuss / Zehe"
    },
    {
      "language" : "it-CH",
      "value" : "piede / dito del piede"
    }]
  },
  {
    "code" : "71934003",
    "display" : "Genital structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Genitalien"
    },
    {
      "language" : "fr-CH",
      "value" : "organes génitaux"
    },
    {
      "language" : "it-CH",
      "value" : "genitali"
    }]
  },
  {
    "code" : "45048000",
    "display" : "Neck structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Hals / Nacken"
    },
    {
      "language" : "it-CH",
      "value" : "collo / nuca"
    }]
  },
  {
    "code" : "85562004",
    "display" : "Hand structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Hand / Finger"
    },
    {
      "language" : "it-CH",
      "value" : "mano / dito"
    }]
  },
  {
    "code" : "8205005",
    "display" : "Wrist region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Handgelenk"
    },
    {
      "language" : "fr-CH",
      "value" : "poignet"
    },
    {
      "language" : "it-CH",
      "value" : "polso"
    }]
  },
  {
    "code" : "661005",
    "display" : "Jaw region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Kiefer"
    },
    {
      "language" : "it-CH",
      "value" : "mascella"
    }]
  },
  {
    "code" : "72696002",
    "display" : "Knee region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Knie"
    },
    {
      "language" : "fr-CH",
      "value" : "genou"
    },
    {
      "language" : "it-CH",
      "value" : "ginocchio"
    }]
  },
  {
    "code" : "344001",
    "display" : "Ankle region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Knöchel / Sprunggelenk"
    },
    {
      "language" : "fr-CH",
      "value" : "cheville"
    },
    {
      "language" : "it-CH",
      "value" : "caviglia"
    }]
  },
  {
    "code" : "312533001",
    "display" : "Structure of mouth and/or pharynx",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Mund / Rachen"
    },
    {
      "language" : "fr-CH",
      "value" : "bouche / gorge"
    },
    {
      "language" : "it-CH",
      "value" : "bocca / faringe"
    }]
  },
  {
    "code" : "45206002",
    "display" : "Nasal structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nase"
    },
    {
      "language" : "fr-CH",
      "value" : "nez"
    },
    {
      "language" : "it-CH",
      "value" : "naso"
    }]
  },
  {
    "code" : "40983000",
    "display" : "Upper arm structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Oberarm"
    },
    {
      "language" : "it-CH",
      "value" : "braccio (parte superiore)"
    }]
  },
  {
    "code" : "68367000",
    "display" : "Thigh structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Oberschenkel"
    },
    {
      "language" : "it-CH",
      "value" : "coscia"
    }]
  },
  {
    "code" : "117590005",
    "display" : "Ear structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ohr"
    },
    {
      "language" : "it-CH",
      "value" : "orecchio"
    }]
  },
  {
    "code" : "16982005",
    "display" : "Shoulder region structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schulter"
    },
    {
      "language" : "fr-CH",
      "value" : "épaule"
    },
    {
      "language" : "it-CH",
      "value" : "spalla"
    }]
  },
  {
    "code" : "51185008",
    "display" : "Thoracic structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Brustkorb"
    },
    {
      "language" : "fr-CH",
      "value" : "thorax"
    },
    {
      "language" : "it-CH",
      "value" : "torace"
    }]
  },
  {
    "code" : "14975008",
    "display" : "Forearm structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unterarm"
    },
    {
      "language" : "it-CH",
      "value" : "avambraccio"
    }]
  },
  {
    "code" : "30021000",
    "display" : "Lower leg structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unterschenkel"
    },
    {
      "language" : "it-CH",
      "value" : "gamba (parte inferiore)"
    }]
  },
  {
    "code" : "46862004",
    "display" : "Buttock structure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gesäss"
    },
    {
      "language" : "it-CH",
      "value" : "glutei"
    }]
  },
  {
    "code" : "245543004",
    "display" : "Dentition",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Zähne"
    },
    {
      "language" : "it-CH",
      "value" : "denti"
    }]
  },
  {
    "code" : "418309003",
    "display" : "Suspicious death",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Aussergewöhnlicher Todesfall"
    },
    {
      "language" : "it-CH",
      "value" : "decesso sospetto"
    }]
  },
  {
    "code" : "47965005",
    "display" : "Differential diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Differenzialdiagnose"
    },
    {
      "language" : "it-CH",
      "value" : "diagnosi differenziale"
    }]
  },
  {
    "code" : "14657009",
    "display" : "Established diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gesicherte Diagnose"
    },
    {
      "language" : "it-CH",
      "value" : "diagnosi accertata"
    }]
  },
  {
    "code" : "2931005",
    "display" : "Probable diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verdachtsdiagnose"
    },
    {
      "language" : "it-CH",
      "value" : "diagnosi probabile"
    }]
  },
  {
    "code" : "5558000",
    "display" : "Working diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Arbeitsdiagnose"
    },
    {
      "language" : "it-CH",
      "value" : "diagnosi di lavoro"
    }]
  },
  {
    "code" : "840321001",
    "display" : "Signs of drug withdrawal",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Entzugssymptomatik"
    },
    {
      "language" : "it-CH",
      "value" : "sintomatologia da astinenza"
    }]
  },
  {
    "code" : "25702006",
    "display" : "Alcohol intoxication",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "intoxication alcoolique"
    }]
  },
  {
    "code" : "7895008",
    "display" : "Poisoning by drug AND/OR medicinal substance",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "intoxication médicamenteuse"
    }]
  },
  {
    "code" : "267073005",
    "display" : "Suicidal",
    "designation" : [{
      "language" : "it-CH",
      "value" : "suicidalità"
    }]
  },
  {
    "code" : "281239006",
    "display" : "Acute asthma",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Akutes Asthma bronchiale"
    },
    {
      "language" : "it-CH",
      "value" : "asma bronchiale acuta"
    }]
  },
  {
    "code" : "409623005",
    "display" : "Respiratory insufficiency",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Ateminsuffizienz"
    },
    {
      "language" : "fr-CH",
      "value" : "insuffisance respiratoire"
    }]
  },
  {
    "code" : "39579001",
    "display" : "Anaphylaxis",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "réaction anaphylactique"
    }]
  },
  {
    "code" : "84114007",
    "display" : "Heart failure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Herzinsuffizienz"
    }]
  },
  {
    "code" : "45007003",
    "display" : "Low blood pressure",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "hypotension"
    }]
  },
  {
    "code" : "355001",
    "display" : "Hemorrhagic shock",
    "designation" : [{
      "language" : "it-CH",
      "value" : "shock emorragico"
    }]
  },
  {
    "code" : "129577007",
    "display" : "Neurogenic shock",
    "designation" : [{
      "language" : "it-CH",
      "value" : "shock neurogeno"
    }]
  },
  {
    "code" : "16472761000119108",
    "display" : "Obstructive shock",
    "designation" : [{
      "language" : "it-CH",
      "value" : "shock ostruttivo"
    }]
  },
  {
    "code" : "95570007",
    "display" : "Kidney stone",
    "designation" : [{
      "language" : "it-CH",
      "value" : "calcolosi renale"
    }]
  },
  {
    "code" : "723188008",
    "display" : "Renal insufficiency",
    "designation" : [{
      "language" : "it-CH",
      "value" : "insufficienza renale"
    }]
  },
  {
    "code" : "267064002",
    "display" : "Retention of urine",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Harnverhalt"
    }]
  },
  {
    "code" : "85189001",
    "display" : "Acute appendicitis",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "appendicite aiguë"
    }]
  },
  {
    "code" : "312158001",
    "display" : "Infection of digestive system",
    "designation" : [{
      "language" : "it-CH",
      "value" : "infezione del sistema digestivo"
    }]
  },
  {
    "code" : "14760008",
    "display" : "Constipation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verstopfung"
    }]
  },
  {
    "code" : "51178009",
    "display" : "Sudden infant death syndrome",
    "designation" : [{
      "language" : "it-CH",
      "value" : "SIDS"
    }]
  },
  {
    "code" : "237840007",
    "display" : "Disorder of electrolytes",
    "designation" : [{
      "language" : "it-CH",
      "value" : "disturbo elettrolitico"
    }]
  },
  {
    "code" : "249366005",
    "display" : "Bleeding from nose",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "épistaxis"
    }]
  },
  {
    "code" : "91302008",
    "display" : "Sepsis",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "sepsis"
    }]
  },
  {
    "code" : "419045004",
    "display" : "Loss of consciousness",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "perte de connaissance"
    }]
  },
  {
    "code" : "3006004",
    "display" : "Disturbance of consciousness",
    "designation" : [{
      "language" : "it-CH",
      "value" : "disturbo della coscienza"
    }]
  },
  {
    "code" : "230456007",
    "display" : "Status epilepticus",
    "designation" : [{
      "language" : "it-CH",
      "value" : "stato di male epilettico"
    }]
  },
  {
    "code" : "738779002",
    "display" : "Spontaneous intracranial hemorrhage",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nichttraumatische intrakranielle Blutung"
    }]
  },
  {
    "code" : "264552009",
    "display" : "Neurological deficit",
    "designation" : [{
      "language" : "it-CH",
      "value" : "deficit neurologici"
    }]
  },
  {
    "code" : "230690007",
    "display" : "Cerebrovascular accident",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stroke"
    }]
  },
  {
    "code" : "362973001",
    "display" : "Disorder of puerperium",
    "designation" : [{
      "language" : "it-CH",
      "value" : "complicazione post-partum"
    }]
  },
  {
    "code" : "398254007",
    "display" : "Pre-eclampsia",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "pré-éclampsie"
    }]
  },
  {
    "code" : "404640003",
    "display" : "Dizziness",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "état vertigineux"
    },
    {
      "language" : "it-CH",
      "value" : "vertigini"
    }]
  },
  {
    "code" : "419620001",
    "display" : "Death",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Exitus letalis"
    },
    {
      "language" : "fr-CH",
      "value" : "décès"
    }]
  },
  {
    "code" : "371704001",
    "display" : "Injury due to chemical exposure",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Chemische Verletzung"
    },
    {
      "language" : "it-CH",
      "value" : "lesione chimica"
    }]
  },
  {
    "code" : "127295002",
    "display" : "Traumatic brain injury",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schädelhirntrauma"
    }]
  },
  {
    "code" : "397181002",
    "display" : "Open fracture",
    "designation" : [{
      "language" : "it-CH",
      "value" : "frattura aperta"
    }]
  },
  {
    "code" : "426284001",
    "display" : "Chemical burn",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "brûlure chimique"
    }]
  },
  {
    "code" : "39104002",
    "display" : "Illness",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "maladie"
    }]
  },
  {
    "code" : "19440001",
    "display" : "Explosion",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Explosion"
    },
    {
      "language" : "it-CH",
      "value" : "esplosione"
    }]
  },
  {
    "code" : "80032004",
    "display" : "Fire",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Brand"
    },
    {
      "language" : "it-CH",
      "value" : "incendio"
    }]
  },
  {
    "code" : "17542004",
    "display" : "Accident while engaged in work-related activity",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "accident du travail"
    }]
  },
  {
    "code" : "57701003",
    "display" : "Accident while engaged in sports activity",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sportunfall"
    },
    {
      "language" : "it-CH",
      "value" : "infortunio sportivo"
    }]
  },
  {
    "code" : "1631000175102",
    "display" : "Patient not asked",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "patient(e) non interrogé(e)"
    },
    {
      "language" : "it-CH",
      "value" : "paziente non interrogato(-a)"
    }]
  },
  {
    "code" : "418161006",
    "display" : "Vehicle accident",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verkehrsunfall"
    },
    {
      "language" : "it-CH",
      "value" : "incidente della circolazione"
    }]
  },
  {
    "code" : "421356009",
    "display" : "Pupil round",
    "designation" : [{
      "language" : "it-CH",
      "value" : "pupilla rotonda"
    }]
  },
  {
    "code" : "79017007",
    "display" : "Deformed pupil",
    "designation" : [{
      "language" : "it-CH",
      "value" : "pupilla deformata"
    }]
  },
  {
    "code" : "23875004",
    "display" : "No pathologic diagnosis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Atemwege frei"
    },
    {
      "language" : "fr-CH",
      "value" : "voies aériennes libres"
    },
    {
      "language" : "it-CH",
      "value" : "vie aeree pervie"
    }]
  },
  {
    "code" : "263821009",
    "display" : "Obstructed",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Obstruiert"
    },
    {
      "language" : "it-CH",
      "value" : "ostruito"
    }]
  },
  {
    "code" : "48387007",
    "display" : "Incision of trachea",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tracheostomie"
    },
    {
      "language" : "fr-CH",
      "value" : "trachéostomie"
    },
    {
      "language" : "it-CH",
      "value" : "tracheostomia"
    }]
  },
  {
    "code" : "301287002",
    "display" : "Expiratory stridor",
    "designation" : [{
      "language" : "it-CH",
      "value" : "stridore espiratorio"
    }]
  },
  {
    "code" : "58596002",
    "display" : "Inspiratory stridor",
    "designation" : [{
      "language" : "it-CH",
      "value" : "stridore inspiratorio"
    }]
  },
  {
    "code" : "397897005",
    "display" : "Paramedic",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rettungssanitäter/Rettungssanitäterin"
    },
    {
      "language" : "it-CH",
      "value" : "soccorritore(-trice)"
    }]
  },
  {
    "code" : "159738005",
    "display" : "Ambulanceman",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Transportsanitäter/Transportsanitäterin"
    },
    {
      "language" : "fr-CH",
      "value" : "technicien(ne) ambulancier(-ère)"
    },
    {
      "language" : "it-CH",
      "value" : "soccorritore(-trice) ausiliario(-a) d'ambulanza"
    }]
  },
  {
    "code" : "309294001",
    "display" : "Emergency department physician",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Notarzt/Notärztin"
    },
    {
      "language" : "it-CH",
      "value" : "medico d'urgenza"
    }]
  },
  {
    "code" : "309445003",
    "display" : "Anesthetic nurse",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Anästhesiepfleger/Anästhesiepflegerin"
    },
    {
      "language" : "it-CH",
      "value" : "infermiere(-a) anestesista"
    }]
  },
  {
    "code" : "309453006",
    "display" : "Registered midwife",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Hebamme"
    }]
  },
  {
    "code" : "224535009",
    "display" : "Registered nurse",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Diplomierter Pflegefachmann / Diplomierte Pflegefachfrau"
    },
    {
      "language" : "it-CH",
      "value" : "infermiere(-a) autorizzato(-a)"
    }]
  },
  {
    "code" : "371246006",
    "display" : "Green color",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Grün"
    },
    {
      "language" : "fr-CH",
      "value" : "vert"
    },
    {
      "language" : "it-CH",
      "value" : "verde"
    }]
  },
  {
    "code" : "371240000",
    "display" : "Red color",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Rot"
    },
    {
      "language" : "it-CH",
      "value" : "rosso"
    }]
  },
  {
    "code" : "371244009",
    "display" : "Yellow color",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gelb"
    },
    {
      "language" : "fr-CH",
      "value" : "jaune"
    },
    {
      "language" : "it-CH",
      "value" : "giallo"
    }]
  },
  {
    "code" : "14406004",
    "display" : "Policeman",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Polizist/Polizistin"
    },
    {
      "language" : "fr-CH",
      "value" : "policier(-ère)"
    },
    {
      "language" : "it-CH",
      "value" : "poliziotto(-a)"
    }]
  },
  {
    "code" : "260407003",
    "display" : "Weak",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schwach"
    },
    {
      "language" : "it-CH",
      "value" : "debole"
    }]
  },
  {
    "code" : "260404005",
    "display" : "Strong",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Stark"
    },
    {
      "language" : "it-CH",
      "value" : "forte"
    }]
  },
  {
    "code" : "7771000",
    "display" : "Left",
    "designation" : [{
      "language" : "it-CH",
      "value" : "lato sinistro"
    }]
  },
  {
    "code" : "24028007",
    "display" : "Right",
    "designation" : [{
      "language" : "it-CH",
      "value" : "lato destro"
    }]
  },
  {
    "code" : "51440002",
    "display" : "Right and left",
    "designation" : [{
      "language" : "it-CH",
      "value" : "destro e sinistro"
    }]
  },
  {
    "code" : "257564005",
    "display" : "Apartment",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Wohnung"
    },
    {
      "language" : "it-CH",
      "value" : "appartamento"
    }]
  },
  {
    "code" : "257688003",
    "display" : "Residential home",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Altersheim"
    },
    {
      "language" : "it-CH",
      "value" : "casa per anziani"
    }]
  },
  {
    "code" : "285141008",
    "display" : "Work environment",
    "designation" : [{
      "language" : "it-CH",
      "value" : "ambiente di lavoro"
    }]
  },
  {
    "code" : "257704009",
    "display" : "Sports ground",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sport / Freizeit"
    },
    {
      "language" : "fr-CH",
      "value" : "sport et loisirs"
    },
    {
      "language" : "it-CH",
      "value" : "sport e svago"
    }]
  },
  {
    "code" : "257710009",
    "display" : "Street",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Strasse / öffentlicher Raum"
    },
    {
      "language" : "fr-CH",
      "value" : "voie publique"
    },
    {
      "language" : "it-CH",
      "value" : "strada / luogo pubblico"
    }]
  },
  {
    "code" : "257674002",
    "display" : "Public building",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Öffentliches Gebäude"
    },
    {
      "language" : "it-CH",
      "value" : "edificio pubblico"
    }]
  },
  {
    "code" : "257603009",
    "display" : "Educational establishment",
    "designation" : [{
      "language" : "it-CH",
      "value" : "istituto di formazione"
    }]
  },
  {
    "code" : "83891005",
    "display" : "Solo practice private office",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Arztpraxis"
    },
    {
      "language" : "it-CH",
      "value" : "studio medico"
    }]
  },
  {
    "code" : "22232009",
    "display" : "Hospital",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Spital"
    }]
  },
  {
    "code" : "274409007",
    "display" : "Special care unit",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Pflegeheim"
    },
    {
      "language" : "fr-CH",
      "value" : "hospice"
    },
    {
      "language" : "it-CH",
      "value" : "casa di cura"
    }]
  },
  {
    "code" : "373784005",
    "display" : "Dispensing medication",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Medikamentenabgabe"
    },
    {
      "language" : "it-CH",
      "value" : "dispensazione di medicamenti"
    }]
  },
  {
    "code" : "260413007",
    "display" : "None",
    "designation" : [{
      "language" : "it-CH",
      "value" : "nessuno"
    }]
  },
  {
    "code" : "386308007",
    "display" : "First aid",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Erste Hilfe"
    },
    {
      "language" : "fr-CH",
      "value" : "premiers secours"
    },
    {
      "language" : "it-CH",
      "value" : "primo soccorso"
    }]
  },
  {
    "code" : "266700009",
    "display" : "Assisted breathing",
    "designation" : [{
      "language" : "it-CH",
      "value" : "respirazione assistita"
    }]
  },
  {
    "code" : "89666000",
    "display" : "Cardiopulmonary resuscitation",
    "designation" : [{
      "language" : "it-CH",
      "value" : "RCP - rianimazione cardiopolmonare"
    }]
  },
  {
    "code" : "19257004",
    "display" : "Defibrillator",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Defibrillator"
    },
    {
      "language" : "it-CH",
      "value" : "defibrillatore"
    }]
  },
  {
    "code" : "10179008",
    "display" : "Invasive",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Invasiv"
    },
    {
      "language" : "fr-CH",
      "value" : "invasif"
    },
    {
      "language" : "it-CH",
      "value" : "invasivo"
    }]
  },
  {
    "code" : "22762002",
    "display" : "Non-invasive",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Nicht invasiv"
    },
    {
      "language" : "it-CH",
      "value" : "non invasivo"
    }]
  },
  {
    "code" : "230040009",
    "display" : "Airway suction technique",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Absaugen der Atemwege"
    },
    {
      "language" : "it-CH",
      "value" : "aspirazione delle vie aeree"
    }]
  },
  {
    "code" : "710971000",
    "display" : "Maintaining clear airway",
    "designation" : [{
      "language" : "it-CH",
      "value" : "mantenimento della pervietà delle vie aeree"
    }]
  },
  {
    "code" : "232666000",
    "display" : "Jaw thrust",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Esmarch-Handgriff"
    },
    {
      "language" : "it-CH",
      "value" : "sublussazione della mandibola"
    }]
  },
  {
    "code" : "706177004",
    "display" : "Inhalation therapy device",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Inhalationsgerät"
    },
    {
      "language" : "fr-CH",
      "value" : "dispositif d'inhalation"
    },
    {
      "language" : "it-CH",
      "value" : "dispositivo per inalazione"
    }]
  },
  {
    "code" : "113011001",
    "display" : "Palpation",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Palpation"
    },
    {
      "language" : "it-CH",
      "value" : "palpazione"
    }]
  },
  {
    "code" : "271823003",
    "display" : "Tachypnea",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "tachypnée"
    }]
  },
  {
    "code" : "23141003",
    "display" : "Gasping for breath",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schnappatmung"
    },
    {
      "language" : "it-CH",
      "value" : "respiro agonico"
    }]
  },
  {
    "code" : "58840004",
    "display" : "Decreased breath sounds",
    "designation" : [{
      "language" : "it-CH",
      "value" : "murmure vescicolare attenuato"
    }]
  },
  {
    "code" : "65949001",
    "display" : "Increased breath sounds",
    "designation" : [{
      "language" : "it-CH",
      "value" : "rumore respiratorio aumentato"
    }]
  },
  {
    "code" : "371820004",
    "display" : "Patient ventilated",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beatmet"
    },
    {
      "language" : "fr-CH",
      "value" : "ventilé"
    },
    {
      "language" : "it-CH",
      "value" : "ventilato"
    }]
  },
  {
    "code" : "231877006",
    "display" : "Worse",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verschlechtert"
    },
    {
      "language" : "fr-CH",
      "value" : "détérioré"
    },
    {
      "language" : "it-CH",
      "value" : "peggiorato"
    }]
  },
  {
    "code" : "260388006",
    "display" : "No status change",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Unverändert"
    },
    {
      "language" : "it-CH",
      "value" : "invariato"
    }]
  },
  {
    "code" : "385425000",
    "display" : "Improved",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Verbessert"
    },
    {
      "language" : "fr-CH",
      "value" : "amélioré"
    },
    {
      "language" : "it-CH",
      "value" : "migliorato"
    }]
  },
  {
    "code" : "260376009",
    "display" : "Enlarged",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Vergrössert"
    },
    {
      "language" : "it-CH",
      "value" : "ingrandito"
    }]
  },
  {
    "code" : "255509001",
    "display" : "Large",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Gross"
    },
    {
      "language" : "it-CH",
      "value" : "grande"
    }]
  },
  {
    "code" : "255507004",
    "display" : "Small",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Klein"
    },
    {
      "language" : "it-CH",
      "value" : "piccolo"
    }]
  },
  {
    "code" : "24199005",
    "display" : "Feeling agitated",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Agitiertheit"
    }]
  },
  {
    "code" : "44695005",
    "display" : "Paralysis",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Lähmung"
    }]
  },
  {
    "code" : "21522001",
    "display" : "Abdominal pain",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Bauchschmerzen"
    }]
  },
  {
    "code" : "301354004",
    "display" : "Pain of ear",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "otalgie"
    },
    {
      "language" : "it-CH",
      "value" : "otalgia"
    }]
  },
  {
    "code" : "27355003",
    "display" : "Toothache",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "mal de dents"
    }]
  },
  {
    "code" : "399153001",
    "display" : "Vertigo",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Schwindel"
    },
    {
      "language" : "it-CH",
      "value" : "vertigine"
    }]
  },
  {
    "code" : "247412007",
    "display" : "Labor pain",
    "designation" : [{
      "language" : "it-CH",
      "value" : "dolore del travaglio"
    }]
  },
  {
    "code" : "422587007",
    "display" : "Nausea",
    "designation" : [{
      "language" : "fr-CH",
      "value" : "nausée"
    }]
  },
  {
    "code" : "28411006",
    "display" : "Neonatologist",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Neonatologe/Neonatologin"
    },
    {
      "language" : "it-CH",
      "value" : "neonatologo(-a)"
    }]
  },
  {
    "code" : "224549000",
    "display" : "Neonatal nurse",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Neonatologie-Pflegefachmann / Neonatologie-Pflegefachfrau"
    },
    {
      "language" : "it-CH",
      "value" : "infermiere(-a) in neonatologia"
    }]
  },
  {
    "code" : "308040008",
    "display" : "Pilot - aircraft",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Pilot/Pilotin"
    },
    {
      "language" : "fr-CH",
      "value" : "pilote"
    },
    {
      "language" : "it-CH",
      "value" : "pilota"
    }]
  },
  {
    "code" : "133932002",
    "display" : "Caregiver",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Betreuer/Betreuerin"
    },
    {
      "language" : "it-CH",
      "value" : "curante"
    }]
  },
  {
    "code" : "62247001",
    "display" : "Family medicine specialist",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Hausarzt/Hausärztin"
    },
    {
      "language" : "it-CH",
      "value" : "medico di famiglia"
    }]
  },
  {
    "code" : "373066001",
    "display" : "Yes",
    "designation" : [{
      "language" : "it-CH",
      "value" : "sì"
    }]
  },
  {
    "code" : "373067005",
    "display" : "No",
    "designation" : [{
      "language" : "it-CH",
      "value" : "no"
    }]
  },
  {
    "code" : "707765006",
    "display" : "On ventilator",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Beatmet"
    },
    {
      "language" : "fr-CH",
      "value" : "ventilé"
    },
    {
      "language" : "it-CH",
      "value" : "ventilato"
    }]
  },
  {
    "code" : "284616006",
    "display" : "Verbally threatening behavior",
    "designation" : [{
      "language" : "it-CH",
      "value" : "comportamento verbalmente minaccioso"
    }]
  },
  {
    "code" : "12405001",
    "display" : "Spitting",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Anspucken"
    },
    {
      "language" : "fr-CH",
      "value" : "crachat"
    },
    {
      "language" : "it-CH",
      "value" : "sputo"
    }]
  },
  {
    "code" : "248109002",
    "display" : "Sexual offending behavior",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Sexuell delinquentes Verhalten"
    },
    {
      "language" : "it-CH",
      "value" : "comportamento sessuale delittuoso"
    }]
  },
  {
    "code" : "386028003",
    "display" : "Surgical patch",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Wundschnellverband"
    },
    {
      "language" : "fr-CH",
      "value" : "pansement rapide"
    },
    {
      "language" : "it-CH",
      "value" : "medicazione rapida"
    }]
  },
  {
    "code" : "9458007",
    "display" : "Elastic bandage",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Elastische Binde"
    },
    {
      "language" : "fr-CH",
      "value" : "bandage élastique"
    },
    {
      "language" : "it-CH",
      "value" : "bendaggio elastico"
    }]
  },
  {
    "code" : "38141007",
    "display" : "Tourniquet",
    "designation" : [{
      "language" : "de-CH",
      "value" : "Tourniquet"
    },
    {
      "language" : "fr-CH",
      "value" : "garrot"
    },
    {
      "language" : "it-CH",
      "value" : "laccio emostatico"
    }]
  }]
}

```
