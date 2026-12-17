# Are you going to answer this question with “no”?

Internet artwork from 2012.

![Screenshot.](https://netplasticism.com/images/screenshot-1024x768-89.jpg)

## Implementation

The PHP artwork keeps its original question, Yes/No answers, custom URL-path answers, randomized color shadows and active-state styling. Custom answers are escaped and their links are encoded as same-origin paths. Query strings are not treated as answers. Answer recording uses a prepared statement and stores the original path answer and timestamp; the existing `server` column receives a serialized empty array rather than request metadata. Existing database records are not modified. The page remains available if recording fails (a generic error is logged server-side). Answer pages are not cached. The inline stylesheet, Sass source and compiled CSS are kept in sync; the Gulp watch task uses the Gulp 4 function API.
