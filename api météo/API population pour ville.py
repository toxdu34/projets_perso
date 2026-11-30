import requests
url="https://geo.api.gouv.fr/communes"

params={"nom":"Paris",
        "boost":"population"}
reponse=requests.get(url, params=params)

donnees=reponse.json()

nom,population=donnees[0]['nom'],donnees[0]['population']

print(nom, population)