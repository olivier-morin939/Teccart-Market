<td>{{ $row->article?->title ?? 'Article indisponible' }}</td>
<td>{{ $row->seller?->fname . ' ' . $row->seller?->lname }}</td>
<td>{{ $row->article ? number_format($row->article->price, 2, ',', ' ') . ' $' : '—' }}</td>
<td>{{ $row->status }}</td>
