# IVR Diagnosis - CH EMS (R4) v2.0.0

## ValueSet: IVR Diagnosis 

 **References** 

* [CH EMS Observation: Diagnosis](StructureDefinition-ch-ems-observation-diagnosis.md)
* [EMS Protocol](StructureDefinition-logicalmodel-ems-protocol.md)

The mapping of some terms of the IVR diagnosis list to SNOMED CT concepts still needs to be verified with the IVR. The codes of these diagnoses may change, see [#75](https://github.com/hl7ch/ch-ems/issues/75) and [#99](https://github.com/hl7ch/ch-ems/issues/99).

### Logical Definition (CLD)

 

### Expansion

-------

 [Description of the above table(s)](http://build.fhir.org/ig/FHIR/ig-guidance/readingIgs.html#terminology). 



## Resource Content

```json
{
  "resourceType" : "ValueSet",
  "id" : "IVR-VS-diagnosis",
  "extension" : [{
    "url" : "http://hl7.org/fhir/StructureDefinition/valueset-supplement",
    "valueCanonical" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR-sct-supplement"
  }],
  "url" : "http://fhir.ch/ig/ch-ems/ValueSet/IVR-VS-diagnosis",
  "version" : "2.0.0",
  "name" : "IVRVSdiagnosis",
  "title" : "IVR Diagnosis",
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
  "description" : "List of the IVR diagnoses (working diagnoses of the emergency medical service), as a parallel possibility to the ICD-10 code. Where a SNOMED CT concept fits, the diagnosis is coded with SNOMED CT; otherwise it is an IVR code. The IVR list groups the diagnoses in four levels (type, localisation, IVR-IAS grouping, leading symptom and working diagnosis); this value set contains the diagnoses of level 4. The body region of an injury is not part of the diagnosis, it is recorded separately with the value set IVR Body Region.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://snomed.info/sct",
      "concept" : [{
        "code" : "840321001",
        "display" : "Signs of drug withdrawal"
      },
      {
        "code" : "25702006",
        "display" : "Alcohol intoxication"
      },
      {
        "code" : "7895008",
        "display" : "Poisoning by drug AND/OR medicinal substance"
      },
      {
        "code" : "52448006",
        "display" : "Dementia"
      },
      {
        "code" : "191956005",
        "display" : "Psychogenic hyperventilation"
      },
      {
        "code" : "267073005",
        "display" : "Suicidal"
      },
      {
        "code" : "281239006",
        "display" : "Acute asthma"
      },
      {
        "code" : "409623005",
        "display" : "Respiratory insufficiency"
      },
      {
        "code" : "79688008",
        "display" : "Respiratory obstruction"
      },
      {
        "code" : "267036007",
        "display" : "Dyspnea"
      },
      {
        "code" : "195951007",
        "display" : "Acute exacerbation of chronic obstructive pulmonary disease"
      },
      {
        "code" : "54150009",
        "display" : "Upper respiratory infection"
      },
      {
        "code" : "50417007",
        "display" : "Lower respiratory tract infection"
      },
      {
        "code" : "19242006",
        "display" : "Pulmonary edema"
      },
      {
        "code" : "394659003",
        "display" : "Acute coronary syndrome"
      },
      {
        "code" : "401303003",
        "display" : "Acute ST segment elevation myocardial infarction"
      },
      {
        "code" : "39579001",
        "display" : "Anaphylaxis"
      },
      {
        "code" : "84114007",
        "display" : "Heart failure"
      },
      {
        "code" : "698247007",
        "display" : "Cardiac arrhythmia"
      },
      {
        "code" : "706882009",
        "display" : "Hypertensive crisis"
      },
      {
        "code" : "45007003",
        "display" : "Low blood pressure"
      },
      {
        "code" : "355001",
        "display" : "Hemorrhagic shock"
      },
      {
        "code" : "89138009",
        "display" : "Cardiogenic shock"
      },
      {
        "code" : "735173007",
        "display" : "Anaphylactic shock"
      },
      {
        "code" : "76571007",
        "display" : "Septic shock"
      },
      {
        "code" : "129577007",
        "display" : "Neurogenic shock"
      },
      {
        "code" : "16472761000119108",
        "display" : "Obstructive shock"
      },
      {
        "code" : "410429000",
        "display" : "Cardiac arrest"
      },
      {
        "code" : "59282003",
        "display" : "Pulmonary embolism"
      },
      {
        "code" : "271594007",
        "display" : "Syncope"
      },
      {
        "code" : "29857009",
        "display" : "Chest pain"
      },
      {
        "code" : "95570007",
        "display" : "Kidney stone"
      },
      {
        "code" : "723188008",
        "display" : "Renal insufficiency"
      },
      {
        "code" : "81996005",
        "display" : "Torsion of testis"
      },
      {
        "code" : "267064002",
        "display" : "Retention of urine"
      },
      {
        "code" : "301822002",
        "display" : "Abnormal vaginal bleeding"
      },
      {
        "code" : "85189001",
        "display" : "Acute appendicitis"
      },
      {
        "code" : "9209005",
        "display" : "Acute abdomen"
      },
      {
        "code" : "74474003",
        "display" : "Gastrointestinal hemorrhage"
      },
      {
        "code" : "312158001",
        "display" : "Infection of digestive system"
      },
      {
        "code" : "81060008",
        "display" : "Intestinal obstruction"
      },
      {
        "code" : "62315008",
        "display" : "Diarrhea"
      },
      {
        "code" : "14760008",
        "display" : "Constipation"
      },
      {
        "code" : "16932000",
        "display" : "Nausea and vomiting"
      },
      {
        "code" : "80384002",
        "display" : "Epiglottitis"
      },
      {
        "code" : "71186008",
        "display" : "Croup"
      },
      {
        "code" : "161891005",
        "display" : "Backache"
      },
      {
        "code" : "51178009",
        "display" : "Sudden infant death syndrome"
      },
      {
        "code" : "302866003",
        "display" : "Hypoglycaemia"
      },
      {
        "code" : "80394007",
        "display" : "Hyperglycemia"
      },
      {
        "code" : "34095006",
        "display" : "Dehydration"
      },
      {
        "code" : "237840007",
        "display" : "Disorder of electrolytes"
      },
      {
        "code" : "249366005",
        "display" : "Bleeding from nose"
      },
      {
        "code" : "386661006",
        "display" : "Fever"
      },
      {
        "code" : "91302008",
        "display" : "Sepsis"
      },
      {
        "code" : "419045004",
        "display" : "Loss of consciousness"
      },
      {
        "code" : "3006004",
        "display" : "Disturbance of consciousness"
      },
      {
        "code" : "41497008",
        "display" : "Febrile convulsion"
      },
      {
        "code" : "91175000",
        "display" : "Seizure"
      },
      {
        "code" : "230456007",
        "display" : "Status epilepticus"
      },
      {
        "code" : "7180009",
        "display" : "Meningitis"
      },
      {
        "code" : "738779002",
        "display" : "Spontaneous intracranial haemorrhage"
      },
      {
        "code" : "264552009",
        "display" : "Neurological deficit"
      },
      {
        "code" : "286933003",
        "display" : "Confusional state"
      },
      {
        "code" : "230690007",
        "display" : "Cerebrovascular accident"
      },
      {
        "code" : "362973001",
        "display" : "Disorder of puerperium"
      },
      {
        "code" : "398254007",
        "display" : "Pre-eclampsia"
      },
      {
        "code" : "34801009",
        "display" : "Ectopic pregnancy"
      },
      {
        "code" : "48782003",
        "display" : "Delivery normal"
      },
      {
        "code" : "404640003",
        "display" : "Dizziness"
      },
      {
        "code" : "419620001",
        "display" : "Death"
      },
      {
        "code" : "371704001",
        "display" : "Injury due to chemical exposure"
      },
      {
        "code" : "87970004",
        "display" : "Nonfatal submersion"
      },
      {
        "code" : "213389000",
        "display" : "Severe multiple injuries"
      },
      {
        "code" : "127295002",
        "display" : "Traumatic brain injury"
      },
      {
        "code" : "44400004",
        "display" : "Toxic effect of venom"
      },
      {
        "code" : "262595009",
        "display" : "Traumatic amputation"
      },
      {
        "code" : "370977006",
        "display" : "Frostbite"
      },
      {
        "code" : "397181002",
        "display" : "Open fracture"
      },
      {
        "code" : "125670008",
        "display" : "Foreign body"
      },
      {
        "code" : "57662003",
        "display" : "Injury of blood vessel"
      },
      {
        "code" : "125587004",
        "display" : "Superficial injury"
      },
      {
        "code" : "125643001",
        "display" : "Open wound"
      },
      {
        "code" : "426284001",
        "display" : "Chemical burn"
      },
      {
        "code" : "125666000",
        "display" : "Burn"
      }]
    },
    {
      "system" : "http://fhir.ch/ig/ch-ems/CodeSystem/IVR",
      "concept" : [{
        "code" : "1000200",
        "display" : "Intoxication with substances"
      },
      {
        "code" : "1000201",
        "display" : "Other intoxication"
      },
      {
        "code" : "1000202",
        "display" : "Psychological decompensation"
      },
      {
        "code" : "1000203",
        "display" : "Other mental and behavioral disorder"
      },
      {
        "code" : "1000204",
        "display" : "Other disease of the respiratory system"
      },
      {
        "code" : "1000205",
        "display" : "Other cardiovascular disease"
      },
      {
        "code" : "1000206",
        "display" : "Venous or arterial vascular occlusion"
      },
      {
        "code" : "1000207",
        "display" : "Aortic aneurysm or aortic dissection"
      },
      {
        "code" : "1000208",
        "display" : "Endocarditis or pericarditis"
      },
      {
        "code" : "1000209",
        "display" : "Non-hemorrhagic shock"
      },
      {
        "code" : "1000210",
        "display" : "Urinary tract infection or urosepsis"
      },
      {
        "code" : "1000211",
        "display" : "Urinary catheter or suprapubic catheter problem"
      },
      {
        "code" : "1000212",
        "display" : "Disease of the gallbladder, liver or pancreas"
      },
      {
        "code" : "1000213",
        "display" : "Pressure injury or injury from prolonged lying"
      },
      {
        "code" : "1000214",
        "display" : "Self-care deficit or social indication"
      },
      {
        "code" : "1000215",
        "display" : "Malaise or weakness"
      },
      {
        "code" : "1000216",
        "display" : "Other endocrine disorder"
      },
      {
        "code" : "1000217",
        "display" : "Other ear, nose and throat disease"
      },
      {
        "code" : "1000218",
        "display" : "Infection without organ assignment"
      },
      {
        "code" : "1000219",
        "display" : "Other neurological disorder"
      },
      {
        "code" : "1000220",
        "display" : "Headache or migraine"
      },
      {
        "code" : "1000221",
        "display" : "Spontaneous abortion or bleeding in pregnancy"
      },
      {
        "code" : "1000222",
        "display" : "Labor contractions"
      },
      {
        "code" : "1000223",
        "display" : "Other disease of the sense organs"
      },
      {
        "code" : "1000224",
        "display" : "Technical cause (pacemaker, ICD, insulin pump etc.)"
      },
      {
        "code" : "1000225",
        "display" : "Healthy or uninjured"
      },
      {
        "code" : "1000226",
        "display" : "Pain of unknown origin"
      },
      {
        "code" : "1000227",
        "display" : "Complication of treatment"
      },
      {
        "code" : "1000233",
        "display" : "Hyperthermia or hypothermia"
      },
      {
        "code" : "1000234",
        "display" : "Inhalation injury"
      },
      {
        "code" : "1000235",
        "display" : "Strangulation"
      },
      {
        "code" : "1000236",
        "display" : "Electrical injury or lightning strike"
      },
      {
        "code" : "1000237",
        "display" : "Diving accident"
      },
      {
        "code" : "1000238",
        "display" : "Foreign body in the airway or traumatic bolus aspiration"
      },
      {
        "code" : "1000239",
        "display" : "Closed fracture"
      },
      {
        "code" : "1000240",
        "display" : "Dislocation, sprain, strain or contusion"
      },
      {
        "code" : "1000241",
        "display" : "Gunshot or stab wound"
      },
      {
        "code" : "1000242",
        "display" : "Lumbago or sciatica"
      }]
    }]
  }
}

```
