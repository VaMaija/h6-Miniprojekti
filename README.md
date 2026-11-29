# h6-Miniprojekti
Tämä on raportti miniprojektista Haaga-Helian kurssille ICI001AS3A-3017 Palvelinten hallinta. 
Lisää Tero Karvisen kursseista [täällä](https://terokarvinen.com/courses/)

# Verkkokaupan taustatarkistin (Domain Trust Checker)


* **Tekijät:** Macobra87 & VaMaija
* **Lisenssi:** [GNU General Public License v3.0](LICENSE)
* **Teknologia:** Ansible, Apache2, PHP, UFW, `whois`, `dnsutils`


## Tiivistelmä 
Pystyttää yhdellä komennolla idempotentisti kovennetun Apache2-verkkopalvelimen ja selainpohjaisen tarkistustyökalun, jolla voi selvittää verkkokaupan domainin käyttöönottoajankohdan ja sijaintitiedot (`whois` ja `nslookup`) ennen maksukorttitietojen luovuttamista.

## Mitä ohjelma tekee?

Verkossa on paljon epämääräisiä ja huijauksia varten perustettuja huijausverkkokauppoja ja muita sivustoja. Tämä ohjelma on tehty, jotta ihmiset välttyisivät pienellä vaivalla pahimmilta huijauksilta. Projekti automatisoi palvelinympäristön ja työkalun käyttöönoton, jonka avulla loppukäyttäjät voivat tarkistaa:

1. **Domainin rekisteröintiajankohdan (`whois`)**: Juuri luotu verkkotunnus voi olla merkki epäluotettavasta sivustosta. Domainin perusteella tarkastetaan onko kyseessä vanha ja luotettavaksi osoittautunut sivusto vai erittäin tuore sivusto, jolloin verkkosivulle ei kannata syöttää luottokorttitietojaan tai pankkitunnuksiaan.   
2. **Sijainnin ja nimipalvelutiedot (`nslookup` & `whois`)**: Näyttää palvelimen IP-osoitteet, nimipalvelimet ja rekisteröijän maakoodin, mikäli ne on saatavissa. 
3. **Tietoturva ja palomuuri (`ufw`)**: Ansible koventaa palvelimen sallimalla vain välttämättömän liikenteen (`22/tcp` SSH ja `80/tcp` HTTP).

## Rakenne ja idempotenssi

Projekti noudattaa *Infrastructure as Code* -periaatteita eikä käytä shell-skriptejä järjestelmän määrittelyyn:

* `site.yml` – Pääohjelma (playbook), joka yhdistää roolit.
* `hosts.ini` – Kohdekoneiden määrittely (oletuksena `localhost`).
* `roles/firewall/` – Asentaa ja konfiguroi UFW-palomuurin (`ufw`-moduuli).
* `roles/domaincheck/` – Asentaa Apache2:n, PHP:n, `whois`- ja `dnsutils`-paketit (`apt`), poistaa oletussivun (`file`), vie sovelluksen paikalleen (`copy`) ja varmistaa palvelun käynnissäolon (`service`).

Toistettaessa `ansible-playbook -i hosts.ini site.yml -K` uudelleen tulos on **`changed=0`**.


## Käyttöönotto (Quick Start)

Testattu puhtaalla Debian-pohjaisella Linux-koneella (esim. Debian 12/13). Voit asentaa ja käynnistää koko palvelun kolmella komennolla:

```bash
sudo apt-get update && sudo apt-get install -y git ansible
git clone https://github.com/VaMaija/h6-Miniprojekti
cd h6-Miniprojekti && ansible-playbook -i hosts.ini site.yml -K 
```

huom! Mikäli sinulla on käytössäsi porttia 80 -käyttävä ohjelma (esim Nginx-verkkopalvelin) sammuta sen käyttö:   
    $sudo systemctl stop nginx  
Tyhjennä myös verkkopalvelimen välimuisti.  
    
    

Kun ajo on valmis, avaa selaimella osoite **`http://localhost`** ja syötä tarkistettavan sivuston osoite (esim. `verkkokauppa.com`). 

<img width="560" height="377" alt="Näyttökuva 2026-11-29 180750" src="https://github.com/user-attachments/assets/384866cf-9b11-497c-95a0-4d5f677f9d92" />  

<img width="424" height="197" alt="Näyttökuva 2026-11-29 180923" src="https://github.com/user-attachments/assets/782ab99d-64fe-498f-ab98-cbda47e74160" />  




## Lähteet ja tekoälyn käyttö

* Karvinen, Tero 2026: *Palvelinten hallinta – h6 Miniprojekti*. Luettavissa: https://terokarvinen.com
* Ansible Documentation 2026: *Ansible Builtin & Community.General Modules* (`apt`, `copy`, `file`, `service`, `ufw`). Luettavissa: https://ansible.com
* Google Gemini 2026: Käytetty apuna projektin arkkitehtuurin jäsentelyssä, PHP-käyttöliittymän syötteen suodatuksessa (`escapeshellarg`) sekä `README.md`-dokumentaation muotoilussa.
