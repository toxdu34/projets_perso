import requests


url = "https://overpass-api.de/api/interpreter"

param = """
[out:json][timeout:25];
(
  area["name"="Pézenas"]->.searchArea;
  
  node["amenity"="recycling"]["recycling_type"="container"]["recycling:food_waste"="yes"]["lat"="3.4142178"](area.searchArea);
  
);
out body;
>;
out skel qt;
"""

response = requests.get(url, params={'data': param})

if response.status_code == 200:
    data = response.json()
    liste=[]
    print(data)
    for elt in data["elements"]:
        try :
            unique=[]
            #print("lat : ")
            #print(elt["lat"])
           # print("long : ")
           # print(elt["lon"])
            unique.append(elt["lat"])
            unique.append(elt["lon"])
            liste.append(unique)
        except :
            print("pas de lat ou long")
else:
    print("Request failed with status code:", response.status_code)
print(liste)

#way["amenity"="recycling"](area.searchArea);
#relation["amenity"="recycling"](area.searchArea);