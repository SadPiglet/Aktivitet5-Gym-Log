const exerciseContainer = document.getElementById('exercises-container');
const addExerciseButton = document.getElementById('add-exercise');

let exerciseCount = 1;

function addSet(setsContainer, exerciseIndex, setIndex) {
  const setFieldset = document.createElement('fieldset');
  setFieldset.classList.add('set');

  setFieldset.innerHTML = `
    <legend>Set ${setIndex + 1}</legend>
    
    <label for="reps_${exerciseIndex}_${setIndex}">Reps:</label>
    <input
      type="number"
      id="reps_${exerciseIndex}_${setIndex}"
      name="exercises[${exerciseIndex}][sets][${setIndex}][reps]"
      min="1"
      required
    >
    
    <label for="weight_${exerciseIndex}_${setIndex}">Weight (kg):</label>
    <input
      type="number"
      id="weight_${exerciseIndex}_${setIndex}"
      name="exercises[${exerciseIndex}][sets][${setIndex}][weight]"
      min="0"
      step="0.01"
      required
    >
  `;

  setsContainer.appendChild(setFieldset);
}


function addSetButton(setsContainer, exerciseIndex, existingButton = null) {
  const button = existingButton || document.createElement('button');

  button.type = 'button';
  button.textContent = 'Add Set';

  let setCount = setsContainer.querySelectorAll('.set').length;

  button.addEventListener('click', () => {
    addSet(setsContainer, exerciseIndex, setCount);
    setCount++;

    setsContainer.appendChild(button);
  });

  if (!existingButton) {
    setsContainer.appendChild(button);
  }
}

addExerciseButton.addEventListener('click', () => {

  const exerciseFieldset = document.createElement('fieldset');
  exerciseFieldset.classList.add('exercise');

  exerciseFieldset.innerHTML = `
    <legend>Exercise ${exerciseCount + 1}</legend>
    
    <label for="exercise_name_${exerciseCount}">Exercise:</label>
    <input
      type="text"
      id="exercise_name_${exerciseCount}"
      name="exercises[${exerciseCount}][name]"
      required
    >
    
    <div class="sets-container">

    </div>
  `;

  exerciseContainer.appendChild(exerciseFieldset);

  const setsContainer = exerciseFieldset.querySelector('.sets-container');

  addSet(setsContainer, exerciseCount, 0);
  addSetButton(setsContainer, exerciseCount);

  exerciseCount++;
  
});

const firstSetsContainer = document.querySelector('#exercises-container .sets-container');
const addFirstSetButton = document.getElementById('add-first-set');

addSetButton(firstSetsContainer, 0, addFirstSetButton);
