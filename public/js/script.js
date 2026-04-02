
const filieres = {
  "2ITE": ["2ITE-1", "2ITE-2", "2ITE-3"],
  "ISIC": ["ISIC-1", "ISIC-2", "ISIC-3"],
  "CCN": ["CCN-1", "CCN-2", "CCN-3"]
};

const filiereSelect = document.getElementById("filiere");
const classeSelect = document.getElementById("classe");

filiereSelect.addEventListener("change", function () {
  const selectedFiliere = filiereSelect.value;

  if (selectedFiliere) {
    classeSelect.innerHTML = "";
    filieres[selectedFiliere].forEach(classe => {
      const option = document.createElement("option");
      option.value = classe;
      option.textContent = classe;
      classeSelect.appendChild(option);
    });
  } else {
    classeSelect.innerHTML = "<option value=''>-- Sélectionnez d'abord une filière --</option>";
  }
});


