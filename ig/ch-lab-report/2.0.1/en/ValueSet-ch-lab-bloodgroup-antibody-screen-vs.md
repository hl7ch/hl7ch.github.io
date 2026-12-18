# CH LAB-Report BloodGroup Antibody Screen Test (LOINC codes) - CH LAB-Report (R4) v2.0.1

## ValueSet: CH LAB-Report BloodGroup Antibody Screen Test (LOINC codes) 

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
  "id" : "ch-lab-bloodgroup-antibody-screen-vs",
  "url" : "http://fhir.ch/ig/ch-lab-report/ValueSet/ch-lab-bloodgroup-antibody-screen-vs",
  "version" : "2.0.1",
  "name" : "ChLabBloodGroupAntibodyScreen",
  "title" : "CH LAB-Report BloodGroup Antibody Screen Test (LOINC codes)",
  "status" : "draft",
  "experimental" : false,
  "date" : "2024-05-10T10:21:46+00:00",
  "publisher" : "HL7 Switzerland",
  "contact" : [{
    "name" : "HL7 Switzerland",
    "telecom" : [{
      "system" : "url",
      "value" : "https://www.hl7.ch"
    }]
  },
  {
    "name" : "Marcel Hanselmann",
    "telecom" : [{
      "system" : "email",
      "value" : "laborprojektgruppe@gmail.com",
      "use" : "work"
    }]
  }],
  "description" : "This value set is used in the ChLabObservationBloodGroup profile. It represents\natypical IgG antibodies prior to transfusion or during pregnancy. The screening test is designed\nspecifically to detect IgG antibodies and some IgM antibodies (non ABO) may also be detected.\nAntibodies detected by the antibody screen should then be identified, and a titer performed if\nthe antibody identified is considered to be clinically significant during pregnancy.",
  "jurisdiction" : [{
    "coding" : [{
      "system" : "urn:iso:std:iso:3166",
      "code" : "CH"
    }]
  }],
  "copyright" : "CC0-1.0",
  "compose" : {
    "include" : [{
      "system" : "http://loinc.org",
      "concept" : [{
        "code" : "101678-1",
        "display" : "Blood group antibody screen [Presence] in Blood from Newborn"
      },
      {
        "code" : "14606-8",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "15343-7",
        "display" : "Blood group antibody screen [Titer] in Serum or Plasma"
      },
      {
        "code" : "18273-3",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma from Blood product unit"
      },
      {
        "code" : "18274-1",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma from Donor"
      },
      {
        "code" : "30008-7",
        "display" : "Blood group antibody screen [Titer] in Serum or Plasma by Albumin technique"
      },
      {
        "code" : "32638-9",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Saline method"
      },
      {
        "code" : "46271-3",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma --after transfusion reaction"
      },
      {
        "code" : "69369-7",
        "display" : "Blood group antibody screen [Presence] in Cord blood"
      },
      {
        "code" : "75263-4",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by GEL"
      },
      {
        "code" : "75264-2",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Low ionic strength saline (LISS)"
      },
      {
        "code" : "75265-9",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Polyethylene glycol (PEG) method"
      },
      {
        "code" : "890-4",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma"
      },
      {
        "code" : "891-2",
        "display" : "Blood group antibody screen.cell I [Presence] in Serum or Plasma"
      },
      {
        "code" : "892-0",
        "display" : "Blood group antibody screen.cell III [Presence] in Serum or Plasma"
      },
      {
        "code" : "893-8",
        "display" : "Blood group antibody screen.autologous [Interpretation] in Serum or Plasma"
      },
      {
        "code" : "894-6",
        "display" : "Blood group antibody screen.cell II [Presence] in Serum or Plasma"
      },
      {
        "code" : "895-3",
        "display" : "Blood group antibody screen.cells I+II+III [Presence] in Serum or Plasma"
      },
      {
        "code" : "896-1",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Cold absorption"
      },
      {
        "code" : "897-9",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Elution"
      },
      {
        "code" : "898-7",
        "display" : "Blood group antibody screen.cell I [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "899-5",
        "display" : "Blood group antibody screen.cell II [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "900-1",
        "display" : "Blood group antibody screen.cell III [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "901-9",
        "display" : "Blood group antibody screen.cells I+II+III [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "902-7",
        "display" : "Blood group antibody screen.autologous [Presence] in Serum or Plasma by Prewarmed"
      },
      {
        "code" : "903-5",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by RESt absorption"
      },
      {
        "code" : "904-3",
        "display" : "Blood group antibody screen [Presence] in Serum or Plasma by Warm absorption"
      }]
    }]
  }
}

```
