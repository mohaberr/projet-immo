<div class="property-card h-100">
    <div class="card h-100 shadow-sm border-0">
        <!-- Image de la propriété -->
        <div class="position-relative">
            @if($property->mainImage)
                <img src="{{ $property->mainImage->full_image_url }}" 
                     class="card-img-top" 
                     alt="{{ $property->title }}" 
                     style="height: 250px; object-fit: cover;">
            @else
                <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" 
                     class="card-img-top" 
                     alt="{{ $property->title }}" 
                     style="height: 250px; object-fit: cover;">
            @endif
            
            <!-- Badge du type de transaction -->
            <span class="badge position-absolute top-0 start-0 m-2 
                @if($property->transaction_type === 'vente') bg-success @else bg-info @endif">
                {{ ucfirst($property->transaction_type) }}
            </span>
            
            <!-- Badge vedette -->
            @if($property->is_featured)
                <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                    <i class="fas fa-star"></i> {{ __('app.featured') }}
                </span>
            @endif
        </div>
        
        <div class="card-body d-flex flex-column">
            <!-- Titre et prix -->
            <h5 class="card-title fw-bold">{{ $property->title }}</h5>
            <p class="h4 text-primary fw-bold mb-2">{{ $property->formatted_price }}</p>
            
            <!-- Localisation -->
            <p class="text-muted mb-2">
                <i class="fas fa-map-marker-alt me-1"></i>
                {{ $property->address }}, {{ $property->city }}
            </p>
            
            <!-- Caractéristiques -->
            <div class="property-features mb-3">
                <div class="row text-center text-muted small">
                    @if($property->surface_area)
                        <div class="col-4">
                            <i class="fas fa-expand-arrows-alt d-block"></i>
                            {{ $property->surface_area }} m²
                        </div>
                    @endif
                    @if($property->bedrooms)
                        <div class="col-4">
                            <i class="fas fa-bed d-block"></i>
                            {{ $property->bedrooms }} ch.
                        </div>
                    @endif
                    @if($property->bathrooms)
                        <div class="col-4">
                            <i class="fas fa-bath d-block"></i>
                            {{ $property->bathrooms }} sdb.
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Type de bien -->
            <p class="text-muted small mb-2">
                <i class="fas fa-home me-1"></i>
                {{ ucfirst($property->type) }}
            </p>
            
            <!-- Courtier -->
            <p class="text-muted small mb-3">
                <i class="fas fa-user-tie me-1"></i>
                {{ __('app.by') }} {{ $property->user->name }}
                @if($property->user->isCourtier())
                    <span class="badge bg-light text-dark">{{ __('app.broker') }}</span>
                @endif
            </p>
            
            <!-- Bouton voir plus -->
            <div class="mt-auto">
                <a href="{{ route('properties.show', $property) }}" 
                   class="btn btn-primary w-100">
                    <i class="fas fa-eye me-2"></i>{{ __('app.view_details') }}
                </a>
            </div>
        </div>
    </div>
</div>
