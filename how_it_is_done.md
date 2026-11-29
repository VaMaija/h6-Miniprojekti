

### ohjeet askel askeleelta: 
_Ohjeet, jotka olisin itse halunnut lukea._

Luo Githubiin reposity, jossa on  README.md and licence GNU 3.0. Reposity on julkinen tässä vaiheessa.  

<img width="443" height="421" alt="Näyttökuva 2026-11-29 100436" src="https://github.com/user-attachments/assets/1181c601-0c35-49d1-b27d-e5d019ce714f" />



Lisää parityökaveri githubin asetukset-valikosta 

<img width="944" height="278" alt="Näyttökuva 2026-11-29 112530" src="https://github.com/user-attachments/assets/65f5a815-9681-4eb0-aec6-0ac8af05a0e4" />  


    maija@Virtuaali:~$ git clone https://github.com/VaMaija/h6-Miniprojekti  //Kloonaa reposity koneellesi 
    maija@Virtuaali:~$ ls  //tarkasta löytyykö koneeltasi kansio h6-Miniprojekti  
    maija@Virtuaali:~$ cd h6-Miniprojekti/  //mene kansioon
    maija@Virtuaali:~/h6-Miniprojekti$ git pull  //vedä githubin kautta ajantasainen tiedosto muokattavaksi  
    maija@Virtuaali:~/h6-Miniprojekti$ micro how_it_is_done.md //muokkaa tekstinkäsittelyohjelmalla haluamaasi tiedostoa. 
    maija@Virtuaali:~/h6-Miniprojekti$ git add . //Avaa nykyisen kansion ja sen alikansioiden muuttuneet tiedostot gitin "staging arealle" päivitystä varten. 
    maija@Virtuaali:~/h6-Miniprojekti$ git commit -m "Lisäsin ensimmäiset ohjeet tekstinä" //commmit, eli antaa kommentin päivitykseen
    maija@Virtuaali:~/h6-Miniprojekti$ git push //päivittää tiedot githubin päähän näkyviin. 

    maija@Virtuaali:~/h6-Miniprojekti$ mkdir public_site  
    maija@Virtuaali:~/h6-Miniprojekti$ ls -l  //tarkasta public_siten oikeudet
    
    
    maija@Virtuaali:~$ cd  ansible/roles
    maija@Virtuaali:~/ansible/roles$ mkdir -p miniprojekti/tasks/  //luo ansibleen roolin miniprojekti  
      
    
    
    

    
