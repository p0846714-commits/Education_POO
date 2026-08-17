anneeScolaires(id SERIAL PRIMARY KEY,nom VARCHAR (30) UNIQUE NOT NULL, date DATE DEFAULT CURRENT_DATE);
eleves( id SERIAL PRIMARY KEY, nom VARCHAR (50) NOT NULL, prenom VARCHAR (50) NOT NULL, matricule VARCHAR (30) UNIQUE NOT NULL);
classes( id SERIAL PRIMARY KEY,nomClasse VARCHAR (30) UNIQUE NOT NULL);
inscriptions(id SERIAL PRIMARY KEY, annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE , eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE, classe_id INT REFERENCES classes(id) ON DELETE CASCADE);
reinscriptions(id SERIAL PRIMARY KEY, annee_id INT REFERENCES anneeScolaires(id) ON DELETE CASCADE , eleve_id INT REFERENCES eleves(id) ON DELETE CASCADE, classe_id INT REFERENCES classes(id) ON DELETE CASCADE);
roles(id SERIAL PRIMARY KEY, nomRole VARCHAR (50) NOT NULL);
utilisateurs(id SERIAL PRIMARY KEY,nom VARCHAR (50) NOT NULL,prenom VARCHAR (50) NOT NULL,telephone VARCHAR (30) UNIQUE NOT NULL,email VARCHAR (30) UNIQUE NOT NULL,role_id INT REFERENCES roles(id));
transfertEntrant(id SERIAL,statut VARCHAR(25));
transfertSortant(id SERIAL,statut VARCHAR(25))







        