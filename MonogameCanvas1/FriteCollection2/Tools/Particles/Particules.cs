
/*
using Microsoft.Xna.Framework.Graphics;
using System;

namespace FriteCollection2.Tools.Particles;

public interface IParticle<A, Settings> : IDisposable, IDraw, ILoadable<A>
{
    public void Initialize(Settings settings);
    public void Update(float dt);
    public bool Alive { get; set; }
}

public class ParticleGenerator<A, P, Sets> : ILoadable<A>, IDraw, IDisposable where P : IParticle<A, Sets>, new() where Sets: new()
{
    private float delay;
    private P[] data;

    public P this[int index] => data[index];
    public int Capacity => data.Length;

    private ushort index;
    private float timer;
    private float[] _timers;

    private bool _isEmpty;
    public bool IsEmpty => _isEmpty;

    public readonly Sets sets;

    public ParticleGenerator(ushort capacity, ushort pps = 0)
    {
        this.delay = 1f / pps;
        data = new P[capacity];
        _timers = new float[capacity];
        for (ushort i = 0; i < capacity; ++i)
            data[i] = new();
        index = 0;
        timer = delay;
        _isEmpty = true;
        this.sets = new Sets();
    }

    public void Load(A assets, SpriteBatch batch, GraphicsDevice device)
    {
        for (ushort i = 0; i < data.Length; i++)
        {
            data[i].Load(assets, batch, device);
        }
    }

    public void Charboner(float delta)
    {
        timer += delta;
        while (timer > delay)
        {
            timer -= delay;
            Create();
        }
    }

    public void ChangePPS(ushort pps)
    {
        delay = 1f / pps;
    }


    public void ChangePPS(int pps)
    {
        delay = 1f / pps;
    }

    public bool Create()
    {
        if (!data[index].Alive)
        {
            _timers[index] = 0f;
            data[index].Alive = true;
            data[index].Initialize(sets);
            data[index].Update(0f);
            index++;
            if (index >= data.Length)
                index = 0;
            return true;
        }
        return false;
    }

    public void Create(int amount)
    {
        while (amount > 0)
        {
            Create();
            amount--;
        }
    }

    public void Update(float delta)
    {
        _isEmpty = true;
        for (ushort i = 0; i < data.Length; ++i)
        {
            if (data[i].Alive)
            {
                _timers[i] += delta;
                data[i].Update(_timers[i]);
                if (data[i].Alive)
                    _isEmpty = false;
            }
        }
    }

    public void Clear()
    {
        for (ushort i = 0; i < data.Length; ++i)
        {
            if (data[i].Alive)
            {
                data[i].Alive = false;
            }
        }
        _isEmpty = true;
    }

    public void Draw(SpriteBatch batch)
    {
        for (ushort i = 0; i < data.Length; ++i)
        {
            if (data[i].Alive)
                data[i].Draw(batch);
        }
    }

    public void Dispose()
    {
        for (ushort i = 0; i < data.Length; ++i)
        {
            data[i].Dispose();
        }
        data = null;
    }
}
*/