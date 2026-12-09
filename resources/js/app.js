import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {

    const taskList = document.getElementById('task-list');

    if (!taskList) return;

    new Sortable(taskList, {

        animation: 150,

        handle: '.drag-handle',

        onEnd: async () => {

            const taskIds = Array.from(taskList.children)
                .filter(task => task.dataset.id)
                .map(task => task.dataset.id);

            try {

                const response = await fetch(taskList.dataset.reorderUrl, {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                    },

                    body: JSON.stringify({
                        task_ids: taskIds,
                    }),

                });

                if (!response.ok) {
                    throw new Error('Unable to update task priorities.');
                }

                Array.from(taskList.children)
                    .filter(task => task.dataset.id)
                    .forEach((task, index) => {
                        task.querySelector('.task-priority').textContent = index + 1;
                    });

            } catch (error) {

                alert(error.message);
                window.location.reload();

            }

        },

    });

});
