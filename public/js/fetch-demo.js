console.log('JS is connected');

const API = 'https://jsonplaceholder.typicode.com';

async function demo() {
    try {
        const response = await fetch(`${API}/posts/1`);

        if (!response.ok) {
            throw new Error(`Server returned ${response.status}`);
        }

        const post = await response.json();
        console.log(post);
    } catch (error) {
        console.log('Something went wrong:', error.message);
    }
}

demo();
