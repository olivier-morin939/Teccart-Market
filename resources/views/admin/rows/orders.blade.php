<td>{{ $row->listing?->article?->title ?? 'Article indisponible' }}</td>
<td>{{ $row->buyer?->fname . ' ' . $row->buyer?->lname }}</td>
<td>{{ number_format($row->total_price, 2, ',', ' ') . ' $' }}</td>
<td>{{ $row->status }}</td>
