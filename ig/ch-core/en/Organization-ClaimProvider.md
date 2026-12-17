# Klinik für Psychiatrie (Provider) - CH Core (R4) v7.0.0

## Example Organization: Klinik für Psychiatrie (Provider)

Profile: [CH Core Organization](StructureDefinition-ch-core-organization.md)

Klinik für Psychiatrie (urn:oid:2.16.756.5.30.1.123.100.2.1.1#ZSR#Y604801)

-------

| | |
| :--- | :--- |
| Other Id: | [GLN](http://fhir.ch/ig/ch-term/3.5.0/NamingSystem-gln.html)/7601000234438 |
| Contact Detail | * ph: 061 956 99 00
* Spitalgasse 17b5 Basel BS 4000 
 |



## Resource Content

```json
{
  "resourceType" : "Organization",
  "id" : "ClaimProvider",
  "meta" : {
    "profile" : ["http://fhir.ch/ig/ch-core/StructureDefinition/ch-core-organization"]
  },
  "identifier" : [{
    "system" : "urn:oid:2.16.756.5.30.1.123.100.2.1.1",
    "value" : "Y604801"
  },
  {
    "system" : "urn:oid:2.51.1.3",
    "value" : "7601000234438"
  }],
  "name" : "Klinik für Psychiatrie",
  "telecom" : [{
    "system" : "phone",
    "value" : "061 956 99 00"
  }],
  "address" : [{
    "line" : ["Spitalgasse 17b5"],
    "city" : "Basel",
    "state" : "BS",
    "postalCode" : "4000"
  }]
}

```
