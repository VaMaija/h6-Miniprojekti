# h6-Miniprojekti
This is a report about miniproject to HH class ICI001AS3A-3017  
# Verkkokaupan taustatarkistin (Domain Trust Checker)


* **Tekijät:** Macobra87 & *(lisää tähän parisi nimimerkki)*
* **Lisenssi:** [GNU General Public License v3.0](LICENSE)
* **Teknologia:** Ansible, Apache2, PHP, UFW, `whois`, `dnsutils`


## Tiivistelmä 
Pystyttää yhdellä komennolla idempotentisti kovennetun Apache2-verkkopalvelimen ja selainpohjaisen tarkistustyökalun, jolla voi selvittää verkkokaupan domainin käyttöönottoajankohdan ja sijaintitiedot (`whois` ja `nslookup`) ennen maksukorttitietojen luovuttamista.

## Mitä ohjelma tekee?

Verkossa on paljon epämääräisiä ja huijauksia varten perustettuja huijausverkkokauppoja ja muita sivustoja. Tämä ohjelma on tehty, jotta ihmiset välttyisivät pienellä vaivalla pahimmilta huijauksilta. Projekti automatisoi palvelinympäristön ja työkalun käyttöönoton, jonka avulla loppukäyttäjät voivat tarkistaa:

1. **Domainin rekisteröintiajankohdan (`whois`)**: Juuri luotu verkkotunnus voi olla merkki epäluotettavasta sivustosta.
2. **Sijainnin ja nimipalvelutiedot (`nslookup` & `whois`)**: Näyttää palvelimen IP-osoitteet, nimipalvelimet ja rekisteröijän maakoodin.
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
git clone https://github.com
cd domain-trust-checker && ansible-playbook -i hosts.ini site.yml -K
```

Kun ajo on valmis, avaa selaimella osoite **`http://localhost`** ja syötä tarkistettavan sivuston osoite (esim. `verkkokauppa.com`).


## Lähteet ja tekoälyn käyttö

* Karvinen, Tero 2026: *Palvelinten hallinta – h6 Miniprojekti*. Luettavissa: https://terokarvinen.com
* Ansible Documentation 2026: *Ansible Builtin & Community.General Modules* (`apt`, `copy`, `file`, `service`, `ufw`). Luettavissa: https://ansible.com
* Google Gemini 2026: Käytetty apuna projektin arkkitehtuurin jäsentelyssä, PHP-käyttöliittymän syötteen suodatuksessa (`escapeshellarg`) sekä `README.md`-dokumentaation muotoilussa.
